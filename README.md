# WorkflowApp — Business Management System

A full-stack workflow-based business management system built with **Laravel 13**, **MySQL**, and **Bootstrap 5**. Designed for enterprise administrative operations with dynamic workflow automation, RBAC, audit logging, and REST API support.

## Features

- **Dynamic Workflow Engine** — Configure multi-step approval processes via admin dashboard (drag-and-drop builder)
- **Role-Based Access Control** — Admin, Manager, Staff roles with granular permissions
- **CRUD Modules** — Users, Tasks, Business Records
- **Status Tracking** — Pending → In Review → Approved → Rejected → Completed
- **Notifications** — Email + in-app alerts on workflow changes
- **Admin Dashboard** — Analytics charts, activity logs, reports
- **Audit Log System** — Tracks all user actions with IP and metadata
- **Multi-Tenant** — Multiple companies isolated by `company_id`
- **Export** — PDF and Excel reports
- **Activity Timeline** — Per-user activity history
- **REST API** — Sanctum-authenticated endpoints for external integration

## Architecture

```
app/
├── Enums/           # RecordStatus, TaskPriority
├── Models/          # Eloquent models
├── Repositories/    # Repository pattern (Contracts + Eloquent)
├── Services/        # Business logic (WorkflowEngine, AuditLog, Dashboard, Export)
├── Http/
│   ├── Controllers/ # Web + API controllers
│   └── Middleware/  # CheckPermission, EnsureCompanyTenant
└── Notifications/   # Workflow status notifications
```

## Requirements

- PHP 8.3+
- MySQL 8.0+
- Composer
- Node.js (optional, for Vite assets)

## Setup

1. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `DB_*` settings in `.env` for your MySQL database.

2. **Install dependencies & migrate**
   ```bash
   composer install
   php artisan migrate --seed
   ```

3. **Start the server**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000`

## Demo Accounts

| Role    | Email                  | Password  |
|---------|------------------------|-----------|
| Admin   | admin@workflow.app     | password  |
| Manager | manager@workflow.app   | password  |
| Staff   | staff@workflow.app     | password  |

## API Usage

Generate a Sanctum token:
```bash
php artisan tinker
>>> $user = App\Models\User::first();
>>> $user->createToken('api')->plainTextToken;
```

**Endpoints** (prefix: `/api`, header: `Authorization: Bearer {token}`):

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/records` | List business records |
| POST | `/api/records` | Create record |
| GET | `/api/tasks` | List tasks |
| POST | `/api/tasks` | Create task |
| GET | `/api/workflows` | List workflows |
| POST | `/api/workflows/{id}/start` | Start workflow on record |
| POST | `/api/workflow-instances/{id}/transition` | Execute workflow action |

## Workflow Builder

Navigate to **Workflows → Builder** to visually configure steps and transitions using drag-and-drop. Each step maps to a status key and optional role requirement. Transitions define available actions with permission checks.

## License

MIT
