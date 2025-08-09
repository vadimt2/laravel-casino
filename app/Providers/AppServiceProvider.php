<?php

namespace App\Providers;

use App\Interfaces\Repositories\GameSessionRepositoryInterface;
use App\Interfaces\Services\SlotMachineServiceInterface;
use App\Repositories\GameSessionRepository;
use App\Services\SlotMachineService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(GameSessionRepositoryInterface::class, GameSessionRepository::class);
        $this->app->bind(SlotMachineServiceInterface::class, SlotMachineService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
