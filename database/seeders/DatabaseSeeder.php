<?php

namespace Database\Seeders;

use App\Enums\RecordStatus;
use App\Enums\TaskPriority;
use App\Models\BusinessRecord;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowStep;
use App\Models\WorkflowTransition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::create([
            'name' => 'Acme Corporation',
            'slug' => 'acme-corp',
            'email' => 'admin@acme.com',
            'phone' => '+1-555-0100',
            'address' => '123 Business Ave, Suite 100',
            'is_active' => true,
        ]);

        Company::create([
            'name' => 'Globex Industries',
            'slug' => 'globex',
            'email' => 'contact@globex.com',
            'is_active' => true,
        ]);

        $permissions = [
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'module' => 'users'],
            ['name' => 'View Users', 'slug' => 'view-users', 'module' => 'users'],
            ['name' => 'Manage Workflows', 'slug' => 'manage-workflows', 'module' => 'workflows'],
            ['name' => 'Execute Workflows', 'slug' => 'execute-workflows', 'module' => 'workflows'],
            ['name' => 'Manage Records', 'slug' => 'manage-records', 'module' => 'records'],
            ['name' => 'View Records', 'slug' => 'view-records', 'module' => 'records'],
            ['name' => 'Approve Records', 'slug' => 'approve-records', 'module' => 'records'],
            ['name' => 'Manage Tasks', 'slug' => 'manage-tasks', 'module' => 'tasks'],
            ['name' => 'View Tasks', 'slug' => 'view-tasks', 'module' => 'tasks'],
            ['name' => 'View Audit Logs', 'slug' => 'view-audit-logs', 'module' => 'audit'],
            ['name' => 'Export Reports', 'slug' => 'export-reports', 'module' => 'reports'],
        ];

        foreach ($permissions as $perm) {
            Permission::create($perm);
        }

        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin', 'description' => 'Full system access']);
        $managerRole = Role::create(['name' => 'Manager', 'slug' => 'manager', 'description' => 'Manage teams and approve workflows']);
        $staffRole = Role::create(['name' => 'Staff', 'slug' => 'staff', 'description' => 'Standard employee access']);

        $adminRole->permissions()->attach(Permission::pluck('id'));
        $managerRole->permissions()->attach(
            Permission::whereIn('slug', [
                'view-users', 'execute-workflows', 'manage-records', 'view-records',
                'approve-records', 'manage-tasks', 'view-tasks', 'view-audit-logs', 'export-reports',
            ])->pluck('id')
        );
        $staffRole->permissions()->attach(
            Permission::whereIn('slug', ['view-records', 'view-tasks', 'execute-workflows'])->pluck('id')
        );

        $admin = User::create([
            'company_id' => $company->id,
            'role_id' => $adminRole->id,
            'name' => 'System Admin',
            'email' => 'admin@workflow.app',
            'password' => Hash::make('password'),
            'department' => 'IT',
            'is_active' => true,
        ]);

        $manager = User::create([
            'company_id' => $company->id,
            'role_id' => $managerRole->id,
            'name' => 'Jane Manager',
            'email' => 'manager@workflow.app',
            'password' => Hash::make('password'),
            'department' => 'Operations',
            'is_active' => true,
        ]);

        $staff = User::create([
            'company_id' => $company->id,
            'role_id' => $staffRole->id,
            'name' => 'John Staff',
            'email' => 'staff@workflow.app',
            'password' => Hash::make('password'),
            'department' => 'Sales',
            'is_active' => true,
        ]);

        $workflow = Workflow::create([
            'company_id' => $company->id,
            'name' => 'Request Approval',
            'slug' => 'request-approval',
            'description' => 'Standard multi-step approval process for business requests',
            'module' => 'records',
            'is_active' => true,
        ]);

        $steps = [
            WorkflowStep::create(['workflow_id' => $workflow->id, 'name' => 'Pending', 'status_key' => 'pending', 'step_order' => 0, 'position_x' => 50, 'position_y' => 100]),
            WorkflowStep::create(['workflow_id' => $workflow->id, 'name' => 'In Review', 'status_key' => 'in_review', 'step_order' => 1, 'required_role_id' => $managerRole->id, 'position_x' => 300, 'position_y' => 100]),
            WorkflowStep::create(['workflow_id' => $workflow->id, 'name' => 'Approved', 'status_key' => 'approved', 'step_order' => 2, 'required_role_id' => $managerRole->id, 'position_x' => 550, 'position_y' => 50]),
            WorkflowStep::create(['workflow_id' => $workflow->id, 'name' => 'Rejected', 'status_key' => 'rejected', 'step_order' => 3, 'required_role_id' => $managerRole->id, 'position_x' => 550, 'position_y' => 200]),
            WorkflowStep::create(['workflow_id' => $workflow->id, 'name' => 'Completed', 'status_key' => 'completed', 'step_order' => 4, 'position_x' => 800, 'position_y' => 100]),
        ];

        $approvePerm = Permission::where('slug', 'approve-records')->first();

        WorkflowTransition::create(['workflow_id' => $workflow->id, 'from_step_id' => $steps[0]->id, 'to_step_id' => $steps[1]->id, 'action' => 'submit', 'label' => 'Submit for Review']);
        WorkflowTransition::create(['workflow_id' => $workflow->id, 'from_step_id' => $steps[1]->id, 'to_step_id' => $steps[2]->id, 'action' => 'approve', 'label' => 'Approve', 'required_permission_id' => $approvePerm->id]);
        WorkflowTransition::create(['workflow_id' => $workflow->id, 'from_step_id' => $steps[1]->id, 'to_step_id' => $steps[3]->id, 'action' => 'reject', 'label' => 'Reject', 'required_permission_id' => $approvePerm->id]);
        WorkflowTransition::create(['workflow_id' => $workflow->id, 'from_step_id' => $steps[2]->id, 'to_step_id' => $steps[4]->id, 'action' => 'complete', 'label' => 'Mark Complete']);
        WorkflowTransition::create(['workflow_id' => $workflow->id, 'from_step_id' => $steps[3]->id, 'to_step_id' => $steps[0]->id, 'action' => 'reopen', 'label' => 'Reopen']);

        BusinessRecord::create([
            'company_id' => $company->id,
            'title' => 'Office Equipment Purchase',
            'description' => 'Request for new laptops and monitors for the development team.',
            'reference_number' => 'BR-DEMO0001',
            'type' => 'purchase_request',
            'status' => RecordStatus::Pending,
            'created_by' => $staff->id,
        ]);

        BusinessRecord::create([
            'company_id' => $company->id,
            'title' => 'Annual Leave Request',
            'description' => 'Leave request for Q3 vacation period.',
            'reference_number' => 'BR-DEMO0002',
            'type' => 'leave_request',
            'status' => RecordStatus::InReview,
            'created_by' => $staff->id,
        ]);

        Task::create([
            'company_id' => $company->id,
            'title' => 'Review purchase request documentation',
            'description' => 'Verify quotes and budget allocation.',
            'assigned_to' => $manager->id,
            'created_by' => $admin->id,
            'due_date' => now()->addDays(3),
            'priority' => TaskPriority::High,
            'status' => RecordStatus::Pending,
        ]);

        Task::create([
            'company_id' => $company->id,
            'title' => 'Update employee handbook',
            'assigned_to' => $staff->id,
            'created_by' => $manager->id,
            'due_date' => now()->addWeek(),
            'priority' => TaskPriority::Medium,
            'status' => RecordStatus::InReview,
        ]);
    }
}
