<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Workflow;
use App\Repositories\Contracts\WorkflowRepositoryInterface;
use App\Services\AuditLogService;
use App\Services\WorkflowEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkflowController extends Controller
{
    public function __construct(
        private WorkflowRepositoryInterface $workflows,
        private WorkflowEngineService $engine,
        private AuditLogService $auditLog,
    ) {}

    public function index(Request $request)
    {
        $workflows = $this->workflows->paginateForCompany($request->user()->company_id);

        return view('workflows.index', compact('workflows'));
    }

    public function create()
    {
        return view('workflows.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'module' => ['required', 'string', 'max:100'],
        ]);

        $workflow = $this->workflows->create([
            ...$data,
            'company_id' => $request->user()->company_id,
            'slug' => Str::slug($data['name']).'-'.Str::random(4),
            'is_active' => true,
        ]);

        $this->auditLog->log($request->user(), 'created', 'workflows', $workflow, newValues: $data, request: $request);

        return redirect()->route('workflows.builder', $workflow)->with('success', 'Workflow created. Configure steps below.');
    }

    public function show(Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);
        $workflow = $this->workflows->find($workflow->id);

        return view('workflows.show', compact('workflow'));
    }

    public function edit(Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);

        return view('workflows.edit', compact('workflow'));
    }

    public function update(Request $request, Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'module' => ['required', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $this->workflows->update($workflow, $data);
        $this->auditLog->log($request->user(), 'updated', 'workflows', $workflow, newValues: $data, request: $request);

        return redirect()->route('workflows.index')->with('success', 'Workflow updated successfully.');
    }

    public function destroy(Request $request, Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);
        $this->workflows->delete($workflow);
        $this->auditLog->log($request->user(), 'deleted', 'workflows', $workflow, request: $request);

        return redirect()->route('workflows.index')->with('success', 'Workflow deleted.');
    }

    public function builder(Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);
        $workflow = $this->workflows->find($workflow->id);
        $roles = Role::orderBy('name')->get();
        $permissions = Permission::orderBy('module')->orderBy('name')->get();

        $builderSteps = $workflow->steps->map(fn ($s) => [
            'temp_id' => $s->id,
            'name' => $s->name,
            'status_key' => $s->status_key,
            'step_order' => $s->step_order,
            'required_role_id' => $s->required_role_id,
            'position_x' => $s->position_x,
            'position_y' => $s->position_y,
        ])->values();

        $builderTransitions = $workflow->transitions->map(fn ($t) => [
            'from' => $t->from_step_id,
            'to' => $t->to_step_id,
            'action' => $t->action,
            'label' => $t->label,
            'required_permission_id' => $t->required_permission_id,
        ])->values();

        return view('workflows.builder', compact('workflow', 'roles', 'permissions', 'builderSteps', 'builderTransitions'));
    }

    public function saveBuilder(Request $request, Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);

        $data = $request->validate([
            'steps' => ['required', 'array', 'min:1'],
            'steps.*.temp_id' => ['required'],
            'steps.*.name' => ['required', 'string'],
            'steps.*.status_key' => ['required', 'string'],
            'steps.*.step_order' => ['nullable', 'integer'],
            'steps.*.required_role_id' => ['nullable', 'exists:roles,id'],
            'steps.*.position_x' => ['nullable', 'integer'],
            'steps.*.position_y' => ['nullable', 'integer'],
            'transitions' => ['required', 'array'],
            'transitions.*.from' => ['required'],
            'transitions.*.to' => ['required'],
            'transitions.*.action' => ['required', 'string'],
            'transitions.*.label' => ['required', 'string'],
            'transitions.*.required_permission_id' => ['nullable', 'exists:permissions,id'],
        ]);

        $this->engine->saveWorkflowDefinition($workflow, $data['steps'], $data['transitions']);
        $this->auditLog->log($request->user(), 'builder_saved', 'workflows', $workflow, request: $request);

        return response()->json(['message' => 'Workflow definition saved successfully.']);
    }

    private function authorizeWorkflow(Workflow $workflow): void
    {
        if ($workflow->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
