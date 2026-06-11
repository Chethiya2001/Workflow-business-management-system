<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Enums\TaskPriority;
use App\Models\BusinessRecord;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        private TaskRepositoryInterface $tasks,
        private AuditLogService $auditLog,
    ) {}

    public function index(Request $request)
    {
        $tasks = $this->tasks->paginateForCompany(
            $request->user()->company_id,
            $request->only(['status', 'assigned_to', 'search'])
        );

        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {
        $users = User::where('company_id', $request->user()->company_id)->where('is_active', true)->get();
        $records = BusinessRecord::where('company_id', $request->user()->company_id)->get();

        return view('tasks.create', [
            'users' => $users,
            'records' => $records,
            'priorities' => TaskPriority::cases(),
            'statuses' => RecordStatus::cases(),
        ]);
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

        $this->auditLog->log($request->user(), 'created', 'tasks', $task, newValues: $data, request: $request);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);
        $task = $this->tasks->find($task->id);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        $users = User::where('company_id', auth()->user()->company_id)->where('is_active', true)->get();
        $records = BusinessRecord::where('company_id', auth()->user()->company_id)->get();

        return view('tasks.edit', [
            'task' => $task,
            'users' => $users,
            'records' => $records,
            'priorities' => TaskPriority::cases(),
            'statuses' => RecordStatus::cases(),
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'business_record_id' => ['nullable', 'exists:business_records,id'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);

        $old = $task->only(array_keys($data));
        $this->tasks->update($task, $data);
        $this->auditLog->log($request->user(), 'updated', 'tasks', $task, $old, $data, $request);

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated.');
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorizeTask($task);
        $this->tasks->delete($task);
        $this->auditLog->log($request->user(), 'deleted', 'tasks', $task, request: $request);

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    private function authorizeTask(Task $task): void
    {
        if ($task->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
