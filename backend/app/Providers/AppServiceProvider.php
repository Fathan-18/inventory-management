<?php

namespace App\Providers;

use App\Repositories\Contracts\DepartmentRepositoryInterface;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Repositories\Contracts\PositionRepositoryInterface;
use App\Repositories\Eloquent\EloquentDepartmentRepository;
use App\Repositories\Eloquent\EloquentMemberRepository;
use App\Repositories\Eloquent\EloquentPositionRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DepartmentRepositoryInterface::class, EloquentDepartmentRepository::class);
        $this->app->bind(PositionRepositoryInterface::class, EloquentPositionRepository::class);
        $this->app->bind(MemberRepositoryInterface::class, EloquentMemberRepository::class);
        
        $this->app->bind(\App\Repositories\Contracts\CategoryRepositoryInterface::class, \App\Repositories\Eloquent\EloquentCategoryRepository::class);
        $this->app->bind(\App\Repositories\Contracts\InventoryStatusRepositoryInterface::class, \App\Repositories\Eloquent\EloquentInventoryStatusRepository::class);
        $this->app->bind(\App\Repositories\Contracts\InventoryRepositoryInterface::class, \App\Repositories\Eloquent\EloquentInventoryRepository::class);
        $this->app->bind(\App\Repositories\Contracts\DashboardRepositoryInterface::class, \App\Repositories\Eloquent\EloquentDashboardRepository::class);
        $this->app->bind(\App\Repositories\Contracts\ReportRepositoryInterface::class, \App\Repositories\Eloquent\EloquentReportRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
