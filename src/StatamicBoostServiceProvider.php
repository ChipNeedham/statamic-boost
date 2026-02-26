<?php

declare(strict_types=1);

namespace StatamicBoost;

use Illuminate\Support\ServiceProvider;
use Laravel\Mcp\Facades\Mcp;
use StatamicBoost\Mcp\StatamicBoost;
use StatamicBoost\Search\DocIndex;

class StatamicBoostServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/statamic-boost.php',
            'statamic-boost'
        );

        $this->app->singleton(DocIndex::class, function (): DocIndex {
            return new DocIndex(
                config('statamic-boost.docs_path'),
                config('statamic-boost.collections'),
            );
        });
    }

    public function boot(): void
    {
        Mcp::local('statamic-boost', StatamicBoost::class);

        $this->registerPublishing();
        $this->registerCommands();
    }

    protected function registerPublishing(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/statamic-boost.php' => config_path('statamic-boost.php'),
            ], 'statamic-boost-config');
        }
    }

    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\StartCommand::class,
                Console\SyncDocsCommand::class,
            ]);
        }
    }
}
