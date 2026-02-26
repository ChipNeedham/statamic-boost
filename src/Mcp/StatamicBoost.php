<?php

declare(strict_types=1);

namespace StatamicBoost\Mcp;

use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Tool;
use StatamicBoost\Mcp\Tools\SearchDocs;

class StatamicBoost extends Server
{
    protected string $name = 'Statamic Boost';

    protected string $version = '0.0.1';

    protected string $instructions = 'Statamic documentation MCP server. Search the Statamic docs locally for accurate, up-to-date information about Statamic CMS.';

    /**
     * @var array<int, class-string<Tool>>
     */
    protected array $tools = [];

    protected function boot(): void
    {
        $this->tools = [
            SearchDocs::class,
        ];
    }
}
