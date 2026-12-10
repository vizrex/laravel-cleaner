<?php

/*
 * This file is part of vizrex/laravel-cleaner.
 *
 * (c) Vizrex (Private) Limited
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Vizrex\LaravelCleaner;

use Illuminate\Support\ServiceProvider;
use Vizrex\LaravelCleaner\Console\Commands\Cleanup;
use Vizrex\LaravelCleaner\Console\Commands\ClearLog;
use Vizrex\LaravelCleaner\Console\Commands\ClearSession;

class LaravelCleanerProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/resources/lang', 'laravel-cleaner');

        if ($this->app->runningInConsole()) {
            $this->commands([
                Cleanup::class,
                ClearSession::class,
                ClearLog::class,
            ]);
        }
    }
}
