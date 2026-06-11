<?php

namespace App\Repositories\Contracts;

use App\Models\BusinessRecord;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BusinessRecordRepositoryInterface
{
    public function paginateForCompany(int $companyId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?BusinessRecord;

    public function create(array $data): BusinessRecord;

    public function update(BusinessRecord $record, array $data): BusinessRecord;

    public function delete(BusinessRecord $record): bool;
}
