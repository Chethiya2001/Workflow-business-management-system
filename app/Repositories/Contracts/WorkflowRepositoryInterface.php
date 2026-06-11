<?php

namespace App\Repositories\Contracts;

use App\Models\Workflow;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface WorkflowRepositoryInterface
{
    public function allForCompany(int $companyId): Collection;

    public function paginateForCompany(int $companyId, int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Workflow;

    public function findBySlug(int $companyId, string $slug): ?Workflow;

    public function create(array $data): Workflow;

    public function update(Workflow $workflow, array $data): Workflow;

    public function delete(Workflow $workflow): bool;
}
