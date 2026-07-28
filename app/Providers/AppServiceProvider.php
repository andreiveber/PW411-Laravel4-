<?php

namespace App\Providers;

use App\Interfaces\MovieRepositoryInterface;
use App\Repositories\MovieRepository;
use App\Models\Genre;
use App\Observers\GenreObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MovieRepositoryInterface::class, MovieRepository::class);

        // Регистрируем Telescope только для локальной среды
        if ($this->app->environment('local') && 
            class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(\App\Providers\TelescopeServiceProvider::class);
        }
    }

    public function boot(): void
    {
        Genre::observe(GenreObserver::class);
    }
}