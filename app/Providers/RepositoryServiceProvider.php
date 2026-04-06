<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Repositories\AllocationRepositoryInterface;
use App\Domain\Repositories\CycleRecurringExpenseStatusRepositoryInterface;
use App\Domain\Repositories\CycleRepositoryInterface;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\Repositories\SavingsTransactionRepositoryInterface;
use App\Domain\Repositories\TransactionRepositoryInterface;
use App\Domain\Repositories\WeekRepositoryInterface;
use App\Infrastructure\Repositories\EloquentAllocationRepository;
use App\Infrastructure\Repositories\EloquentCycleRecurringExpenseStatusRepository;
use App\Infrastructure\Repositories\EloquentCycleRepository;
use App\Infrastructure\Repositories\EloquentRecurringExpenseRepository;
use App\Infrastructure\Repositories\EloquentSavingsTransactionRepository;
use App\Infrastructure\Repositories\EloquentTransactionRepository;
use App\Infrastructure\Repositories\EloquentWeekRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CycleRepositoryInterface::class, EloquentCycleRepository::class);
        $this->app->bind(WeekRepositoryInterface::class, EloquentWeekRepository::class);
        $this->app->bind(RecurringExpenseRepositoryInterface::class, EloquentRecurringExpenseRepository::class);
        $this->app->bind(TransactionRepositoryInterface::class, EloquentTransactionRepository::class);
        $this->app->bind(SavingsTransactionRepositoryInterface::class, EloquentSavingsTransactionRepository::class);
        $this->app->bind(AllocationRepositoryInterface::class, EloquentAllocationRepository::class);
        $this->app->bind(
            CycleRecurringExpenseStatusRepositoryInterface::class,
            EloquentCycleRecurringExpenseStatusRepository::class
        );
    }
}
