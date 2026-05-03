<?php

namespace App\Providers;

use App\Services\JsonDB;
use Illuminate\Support\ServiceProvider;

class JsonDBServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(JsonDB::class, function () {
            return new JsonDB();
        });
    }

    public function boot(): void
    {
        //
    }
}
