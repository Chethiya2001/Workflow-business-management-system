<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Models\BusinessRecord;
use App\Models\Workflow;
use App\Repositories\Contracts\BusinessRecordRepositoryInterface;
use App\Repositories\Contracts\WorkflowRepositoryInterface;
use App\Services\AuditLogService;
use App\Services\WorkflowEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessRecordController extends Controller
{
    public function __construct(
        private BusinessRecordRepositoryInterface $records,
        private WorkflowRepositoryInterface $workflows,
        private WorkflowEngineService $engine,
        private AuditLogService $auditLog,
    ) {}

    public function index(Request $request)
    {
        $records = $this->records->paginateForCompany(
            $request->user()->company_id,
            $request->only(['status', 'type', 'search'])
        );

        return view('records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $workflows = $this->workflows->allForCompany($request->user()->company_id);

        return view('records.create', [
            'statuses' => RecordStatus::cases(),
            'workflows' => $workflows,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', 'max:100'],
            'workflow_id' => ['nullable', 'exists:workflows,id'],
        ]);

        $record = $this->records->create([
            'company_id' => $request->user()->company_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'reference_number' => 'BR-'.strtoupper(Str::random(8)),
            'status' => RecordStatus::Pending,
            'created_by' => $request->user()->id,
        ]);

        if (! empty($data['workflow_id'])) {
            $workflow = Workflow::findOrFail($data['workflow_id']);
            if ($workflow->company_id === $request->user()->company_id) {
                $this->engine->startWorkflow($workflow, $record, $request->user());
            }
        }

        $this->auditLog->log($request->user(), 'created', 'records', $record, newValues: $data, request: $request);

        return redirect()->route('records.show', $record)->with('success', 'Business record created.');
    }

    public function show(BusinessRecord $record)
    {
        $this->authorizeRecord($record);
        $record = $this->records->find($record->id);
        $instance = $record->workflowInstances()->with('currentStep')->latest()->first();
        $transitions = $instance ? $this->engine->getAvailableTransitions($instance, auth()->user()) : [];

        return view('records.show', compact('record', 'instance', 'transitions'));
    }

    public function edit(BusinessRecord $record)
    {
        $this->authorizeRecord($record);

        return view('records.edit', [
            'record' => $record,
            'statuses' => RecordStatus::cases(),
        ]);
    }

    public function update(Request $request, BusinessRecord $record)
    {
        $this->authorizeRecord($record);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', 'max:100'],
        ]);

        $old = $record->only(['title', 'description', 'type']);
        $this->records->update($record, $data);
        $this->auditLog->log($request->user(), 'updated', 'records', $record, $old, $data, $request);

        return redirect()->route('records.show', $record)->with('success', 'Record updated.');
    }

    public function destroy(Request $request, BusinessRecord $record)
    {
        $this->authorizeRecord($record);
        $this->records->delete($record);
        $this->auditLog->log($request->user(), 'deleted', 'records', $record, request: $request);

        return redirect()->route('records.index')->with('success', 'Record deleted.');
    }

    public function transition(Request $request, BusinessRecord $record)
    {
        $this->authorizeRecord($record);

        $data = $request->validate([
            'action' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $instance = $record->workflowInstances()->latest()->first();
        if (! $instance) {
            return back()->with('error', 'No active workflow instance found.');
        }

        $this->engine->transition($instance, $data['action'], $request->user(), $data['notes'] ?? null);

        return back()->with('success', 'Workflow action performed successfully.');
    }

    private function authorizeRecord(BusinessRecord $record): void
    {
        if ($record->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
