<?php

namespace App\Providers;

use App\Repositories\Contracts\BusinessRecordRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\WorkflowRepositoryInterface;
use App\Repositories\Eloquent\BusinessRecordRepository;
use App\Repositories\Eloquent\TaskRepository;
use App\Repositories\Eloquent\WorkflowRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WorkflowRepositoryInterface::class, WorkflowRepository::class);
        $this->app->bind(BusinessRecordRepositoryInterface::class, BusinessRecordRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
