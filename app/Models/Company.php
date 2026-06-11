<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'email', 'phone', 'address', 'settings', 'is_active'])]
class Company extends Model
{
    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function workflows(): HasMany
    {
        return $this->hasMany(Workflow::class);
    }

    public function businessRecords(): HasMany
    {
        return $this->hasMany(BusinessRecord::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
