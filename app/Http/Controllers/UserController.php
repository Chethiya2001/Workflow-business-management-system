<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\ActivityTimelineService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(
        private AuditLogService $auditLog,
        private ActivityTimelineService $timeline,
    ) {}

    public function index(Request $request)
    {
        $users = User::with('role')
            ->where('company_id', $request->user()->company_id)
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::create([
            ...$data,
            'company_id' => $request->user()->company_id,
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        $this->auditLog->log($request->user(), 'created', 'users', $user, newValues: collect($data)->except('password')->all(), request: $request);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $this->authorizeUser($user);
        $user->load(['role', 'activityTimelines' => fn ($q) => $q->orderByDesc('created_at')->limit(20)]);

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorizeUser($user);
        $roles = Role::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeUser($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $old = $user->only(['name', 'email', 'role_id', 'phone', 'department', 'is_active']);
        $user->update($data);
        $this->auditLog->log($request->user(), 'updated', 'users', $user, $old, collect($data)->except('password')->all(), $request);

        return redirect()->route('users.show', $user)->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorizeUser($user);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        $this->auditLog->log($request->user(), 'deleted', 'users', $user, request: $request);

        return redirect()->route('users.index')->with('success', 'User deleted.');
    }

    private function authorizeUser(User $user): void
    {
        if ($user->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
