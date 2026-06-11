<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    public function __construct(private TaskRepositoryInterface $tasks) {}

    public function index(Request $request)
    {
        $tasks = $this->tasks->paginateForCompany(
            $request->user()->company_id,
            $request->only(['status', 'assigned_to', 'search'])
        );

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'business_record_id' => ['nullable', 'exists:business_records,id'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);

        $task = $this->tasks->create([
            ...$data,
            'company_id' => $request->user()->company_id,
            'created_by' => $request->user()->id,
        ]);

        return response()->json($task->load(['assignee', 'creator']), 201);
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);

        return response()->json($this->tasks->find($task->id));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['sometimes', 'string'],
            'status' => ['sometimes', 'string'],
        ]);

        return response()->json($this->tasks->update($task, $data));
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $this->tasks->delete($task);

        return response()->json(null, 204);
    }

    private function authorizeTask(Task $task): void
    {
        if ($task->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
