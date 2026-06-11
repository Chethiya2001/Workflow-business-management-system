<?php

namespace App\Repositories\Eloquent;

use App\Models\BusinessRecord;
use App\Repositories\Contracts\BusinessRecordRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BusinessRecordRepository implements BusinessRecordRepositoryInterface
{
    public function paginateForCompany(int $companyId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = BusinessRecord::with('creator')
            ->where('company_id', $companyId);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('reference_number', 'like', '%'.$filters['search'].'%');
            });
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    public function find(int $id): ?BusinessRecord
    {
        return BusinessRecord::with(['creator', 'tasks', 'workflowInstances.logs.performer'])->find($id);
    }

    public function create(array $data): BusinessRecord
    {
        return BusinessRecord::create($data);
    }

    public function update(BusinessRecord $record, array $data): BusinessRecord
    {
        $record->update($data);

        return $record->fresh();
    }

    public function delete(BusinessRecord $record): bool
    {
        return (bool) $record->delete();
    }
}
