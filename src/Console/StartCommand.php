<?php

declare(strict_types=1);

namespace StatamicBoost\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand('statamic-boost:mcp', 'Starts Statamic Boost (usually from mcp.json)')]
class StartCommand extends Command
{
    public function handle(): int
    {
        return Artisan::call('mcp:start statamic-boost');
    }
}
