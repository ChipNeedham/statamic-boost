<?php

declare(strict_types=1);

namespace StatamicBoost\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use StatamicBoost\Search\DocIndex;
use StatamicBoost\Search\DocSearcher;

#[IsReadOnly]
class SearchDocs extends Tool
{
    protected string $description = 'Search Statamic documentation. Pass multiple simple, topic-based queries for best results.';

    public function __construct(
        private DocIndex $index,
    ) {}

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        $collections = $this->index->collections();

        $collectionSchema = $schema->string()
            ->description('Filter results to a specific documentation collection.');

        if ($collections !== []) {
            $collectionSchema->enum($collections);
        }

        return [
            'queries' => $schema->array()
                ->items($schema->string())
                ->min(1)
                ->description('Search queries. Use multiple simple, topic-based queries for best results (e.g. ["collections", "entries", "routing"]).')
                ->required(),
            'collection' => $collectionSchema,
            'token_limit' => $schema->integer()
                ->description('Maximum number of tokens in the response.')
                ->default(config('statamic-boost.default_token_limit')),
        ];
    }

    public function handle(Request $request): Response
    {
        $queries = $request->get('queries', []);
        $collection = $request->get('collection');
        $tokenLimit = min(
            (int) $request->get('token_limit', config('statamic-boost.default_token_limit')),
            (int) config('statamic-boost.max_token_limit'),
        );

        if ($queries === []) {
            return Response::error('At least one query is required.');
        }

        $searcher = new DocSearcher($this->index);
        $results = $searcher->search($queries, $collection, $tokenLimit);

        if ($results === []) {
            return Response::text('No results found for: '.implode(', ', $queries));
        }

        $output = [];

        foreach ($results as $result) {
            $output[] = "---\n**{$result['title']}** ({$result['collection']}/{$result['path']})\n\n{$result['content']}";
        }

        return Response::text(implode("\n\n", $output));
    }
}
