<?php

namespace App\Repositories\Eloquent;

use App\Models\Workflow;
use App\Repositories\Contracts\WorkflowRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class WorkflowRepository implements WorkflowRepositoryInterface
{
    public function allForCompany(int $companyId): Collection
    {
        return Workflow::with(['steps', 'transitions'])
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();
    }

    public function paginateForCompany(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return Workflow::withCount('instances')
            ->where('company_id', $companyId)
            ->orderByDesc('updated_at')
            ->paginate($perPage);
    }

    public function find(int $id): ?Workflow
    {
        return Workflow::with(['steps.requiredRole', 'transitions.fromStep', 'transitions.toStep'])->find($id);
    }

    public function findBySlug(int $companyId, string $slug): ?Workflow
    {
        return Workflow::where('company_id', $companyId)->where('slug', $slug)->first();
    }

    public function create(array $data): Workflow
    {
        return Workflow::create($data);
    }

    public function update(Workflow $workflow, array $data): Workflow
    {
        $workflow->update($data);

        return $workflow->fresh();
    }

    public function delete(Workflow $workflow): bool
    {
        return (bool) $workflow->delete();
    }
}
