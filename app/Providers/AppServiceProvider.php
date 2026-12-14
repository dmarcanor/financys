<?php

namespace App\Providers;

use Financys\Account\Domain\AccountHistoryRepository;
use Financys\Account\Domain\AccountRepository;
use Financys\Account\Infrastructure\History\AccountHistoryMongoRepository;
use Financys\Account\Infrastructure\Persistence\AccountPostgreRepository;
use Financys\Auth\Domain\AuthenticationRepository;
use Financys\Auth\Infrastructure\LaravelAuth;
use Illuminate\Support\ServiceProvider;
use Shared\Domain\EventBus;
use Shared\Infrastructure\EventBus\LaravelEventBus;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthenticationRepository::class, LaravelAuth::class);
        $this->app->bind(AccountRepository::class, AccountPostgreRepository::class);
        $this->app->bind(AccountHistoryRepository::class, AccountHistoryMongoRepository::class);
        $this->app->bind(EventBus::class, LaravelEventBus::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
