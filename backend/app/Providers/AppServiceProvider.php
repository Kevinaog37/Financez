<?php

namespace App\Providers;

use App\Services\Auth\AuthService;
use App\Services\Auth\IAuthService;
use App\Services\Accounts\AccountService;
use App\Services\Accounts\IAccountService;
use App\Services\Transactions\ITransactionService;
use App\Services\Transactions\TransactionService;
use Illuminate\Support\ServiceProvider;
use App\Services\User\IUserService;
use App\Services\User\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(IUserService::class, UserService::class);
        $this->app->bind(IAuthService::class, AuthService::class);
        $this->app->bind(IAccountService::class, AccountService::class);
        $this->app->bind(ITransactionService::class, TransactionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(database_path('migrations/custom'));
    }
}
