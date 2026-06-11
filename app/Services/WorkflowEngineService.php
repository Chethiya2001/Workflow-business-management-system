<?php

namespace App\Services;

use App\Enums\RecordStatus;
use App\Models\BusinessRecord;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowInstance;
use App\Models\WorkflowStep;
use App\Models\WorkflowTransition;
use App\Notifications\WorkflowStatusChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WorkflowEngineService
{
    public function __construct(
        private AuditLogService $auditLog,
        private ActivityTimelineService $timeline,
    ) {}

    public function startWorkflow(Workflow $workflow, Model $subject, User $user): WorkflowInstance
    {
        $firstStep = $workflow->steps()->orderBy('step_order')->first();

        if (! $firstStep) {
            throw ValidationException::withMessages(['workflow' => 'Workflow has no steps configured.']);
        }

        return DB::transaction(function () use ($workflow, $subject, $user, $firstStep) {
            $instance = WorkflowInstance::create([
                'workflow_id' => $workflow->id,
                'company_id' => $workflow->company_id,
                'subject_type' => $subject->getMorphClass(),
                'subject_id' => $subject->getKey(),
                'current_step_id' => $firstStep->id,
                'status' => $firstStep->status_key,
                'initiated_by' => $user->id,
            ]);

            $instance->logs()->create([
                'from_step_id' => null,
                'to_step_id' => $firstStep->id,
                'action' => 'start',
                'performed_by' => $user->id,
                'notes' => 'Workflow initiated',
            ]);

            if ($subject instanceof BusinessRecord) {
                $subject->update(['status' => $firstStep->status_key]);
            }

            $this->auditLog->log($user, 'workflow_started', 'workflows', $instance);
            $this->timeline->record($user, 'workflow', "Started workflow: {$workflow->name}", "Record moved to {$firstStep->name}");

            return $instance->load(['currentStep', 'workflow']);
        });
    }

    public function getAvailableTransitions(WorkflowInstance $instance, User $user): array
    {
        if (! $instance->current_step_id) {
            return [];
        }

        return WorkflowTransition::with(['toStep', 'requiredPermission'])
            ->where('workflow_id', $instance->workflow_id)
            ->where('from_step_id', $instance->current_step_id)
            ->get()
            ->filter(fn (WorkflowTransition $t) => $this->canPerformTransition($t, $instance, $user))
            ->values()
            ->all();
    }

    public function transition(WorkflowInstance $instance, string $action, User $user, ?string $notes = null): WorkflowInstance
    {
        $transition = WorkflowTransition::with(['fromStep', 'toStep'])
            ->where('workflow_id', $instance->workflow_id)
            ->where('from_step_id', $instance->current_step_id)
            ->where('action', $action)
            ->first();

        if (! $transition) {
            throw ValidationException::withMessages(['action' => 'Invalid workflow action.']);
        }

        if (! $this->canPerformTransition($transition, $instance, $user)) {
            throw ValidationException::withMessages(['action' => 'You do not have permission to perform this action.']);
        }

        return DB::transaction(function () use ($instance, $transition, $user, $notes) {
            $fromStep = $instance->currentStep;
            $toStep = $transition->toStep;

            $instance->update([
                'current_step_id' => $toStep->id,
                'status' => $toStep->status_key,
                'completed_at' => in_array($toStep->status_key, [RecordStatus::Completed->value, RecordStatus::Rejected->value])
                    ? now()
                    : null,
            ]);

            $instance->logs()->create([
                'from_step_id' => $fromStep?->id,
                'to_step_id' => $toStep->id,
                'action' => $transition->action,
                'performed_by' => $user->id,
                'notes' => $notes,
            ]);

            $subject = $instance->subject;
            if ($subject instanceof BusinessRecord) {
                $subject->update(['status' => $toStep->status_key]);
            }

            $this->notifyStakeholders($instance, $transition, $user);
            $this->auditLog->log($user, 'workflow_transition', 'workflows', $instance, [
                'from' => $fromStep?->name,
                'status' => $fromStep?->status_key,
            ], [
                'to' => $toStep->name,
                'status' => $toStep->status_key,
                'action' => $transition->action,
            ]);
            $this->timeline->record(
                $user,
                'workflow',
                "Workflow action: {$transition->label}",
                "Moved from {$fromStep?->name} to {$toStep->name}",
                ['instance_id' => $instance->id]
            );

            return $instance->fresh(['currentStep', 'workflow', 'logs']);
        });
    }

    public function saveWorkflowDefinition(Workflow $workflow, array $steps, array $transitions): Workflow
    {
        return DB::transaction(function () use ($workflow, $steps, $transitions) {
            $workflow->steps()->delete();

            $stepMap = [];
            foreach ($steps as $index => $stepData) {
                $step = WorkflowStep::create([
                    'workflow_id' => $workflow->id,
                    'name' => $stepData['name'],
                    'status_key' => $stepData['status_key'],
                    'step_order' => $stepData['step_order'] ?? $index,
                    'required_role_id' => $stepData['required_role_id'] ?? null,
                    'position_x' => $stepData['position_x'] ?? ($index * 200),
                    'position_y' => $stepData['position_y'] ?? 100,
                    'config' => $stepData['config'] ?? null,
                ]);
                $stepMap[$stepData['temp_id'] ?? $index] = $step->id;
            }

            $workflow->transitions()->delete();

            foreach ($transitions as $transitionData) {
                WorkflowTransition::create([
                    'workflow_id' => $workflow->id,
                    'from_step_id' => $stepMap[$transitionData['from']] ?? $transitionData['from_step_id'],
                    'to_step_id' => $stepMap[$transitionData['to']] ?? $transitionData['to_step_id'],
                    'action' => $transitionData['action'],
                    'label' => $transitionData['label'],
                    'required_permission_id' => $transitionData['required_permission_id'] ?? null,
                ]);
            }

            return $workflow->fresh(['steps', 'transitions']);
        });
    }

    private function canPerformTransition(WorkflowTransition $transition, WorkflowInstance $instance, User $user): bool
    {
        $currentStep = $instance->currentStep;

        if ($currentStep?->required_role_id && $user->role_id !== $currentStep->required_role_id && ! $user->isAdmin()) {
            return false;
        }

        if ($transition->required_permission_id) {
            $permission = $transition->requiredPermission;
            if ($permission && ! $user->hasPermission($permission->slug)) {
                return false;
            }
        }

        return true;
    }

    private function notifyStakeholders(WorkflowInstance $instance, WorkflowTransition $transition, User $performer): void
    {
        $users = User::where('company_id', $instance->company_id)
            ->where('is_active', true)
            ->where('id', '!=', $performer->id)
            ->get()
            ->filter(fn (User $u) => $u->isAdmin() || $u->isManager());

        foreach ($users as $user) {
            $user->notify(new WorkflowStatusChanged($instance, $transition, $performer));
        }
    }
}
