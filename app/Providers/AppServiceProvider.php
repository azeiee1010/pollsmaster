<?php

namespace App\Providers;

use App\Repositories\Contracts\PollRepositoryInterface;
use App\Repositories\Contracts\VoteRepositoryInterface;
use App\Repositories\PollRepository;
use App\Repositories\VoteRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PollRepositoryInterface::class, PollRepository::class);
        $this->app->bind(VoteRepositoryInterface::class, VoteRepository::class);
    }

    public function boot(): void {}
}
