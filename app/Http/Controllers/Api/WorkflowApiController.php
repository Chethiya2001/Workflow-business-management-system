<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessRecord;
use App\Models\Workflow;
use App\Models\WorkflowInstance;
use App\Repositories\Contracts\WorkflowRepositoryInterface;
use App\Services\WorkflowEngineService;
use Illuminate\Http\Request;

class WorkflowApiController extends Controller
{
    public function __construct(
        private WorkflowRepositoryInterface $workflows,
        private WorkflowEngineService $engine,
    ) {}

    public function index(Request $request)
    {
        return response()->json(
            $this->workflows->allForCompany($request->user()->company_id)
        );
    }

    public function show(Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);

        return response()->json($this->workflows->find($workflow->id));
    }

    public function start(Request $request, Workflow $workflow)
    {
        $this->authorizeWorkflow($workflow);

        $data = $request->validate([
            'business_record_id' => ['required', 'exists:business_records,id'],
        ]);

        $record = BusinessRecord::findOrFail($data['business_record_id']);
        if ($record->company_id !== $request->user()->company_id) {
            abort(403);
        }

        $instance = $this->engine->startWorkflow($workflow, $record, $request->user());

        return response()->json($instance, 201);
    }

    public function transition(Request $request, WorkflowInstance $instance)
    {
        if ($instance->company_id !== $request->user()->company_id) {
            abort(403);
        }

        $data = $request->validate([
            'action' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $instance = $this->engine->transition($instance, $data['action'], $request->user(), $data['notes'] ?? null);

        return response()->json($instance);
    }

    private function authorizeWorkflow(Workflow $workflow): void
    {
        if ($workflow->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
