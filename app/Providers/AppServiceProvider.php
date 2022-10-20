<?php

namespace App\Providers;

use App\Repositories\campaignRepository;
use App\Repositories\Interfaces\campaignRepositoryInterface;
use App\Repositories\Interfaces\questionRepositoryInterface;
use App\Repositories\questionRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\userRepositoryInterface;
use App\Repositories\userRepository;
use App\Repositories\Interfaces\promotionRepositoryInterface;
use App\Repositories\promotionRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(userRepositoryInterface::class, userRepository::class);
        $this->app->bind(campaignRepositoryInterface::class, campaignRepository::class);
        $this->app->bind(questionRepositoryInterface::class, questionRepository::class);
        $this->app->bind(promotionRepositoryInterface::class, promotionRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
