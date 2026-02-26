<?php

use Laravel\Mcp\Request;
use StatamicBoost\Mcp\Tools\SearchDocs;
use StatamicBoost\Search\DocIndex;

it('returns search results for valid queries', function () {
    $tool = app(SearchDocs::class);

    $request = new Request([
        'queries' => ['collection', 'pagination'],
    ]);

    $response = $tool->handle($request);

    $text = (string) $response->content();
    expect($text)->toContain('Collection Tag');
});

it('returns error when no queries provided', function () {
    $tool = app(SearchDocs::class);

    $request = new Request([
        'queries' => [],
    ]);

    $response = $tool->handle($request);

    expect($response->isError())->toBeTrue();
});

it('returns no results message for non-matching queries', function () {
    $tool = app(SearchDocs::class);

    $request = new Request([
        'queries' => ['xyznonexistent'],
    ]);

    $response = $tool->handle($request);

    $text = (string) $response->content();
    expect($text)->toContain('No results found');
});

it('filters results by collection', function () {
    $tool = app(SearchDocs::class);

    $request = new Request([
        'queries' => ['text'],
        'collection' => 'fieldtypes',
    ]);

    $response = $tool->handle($request);

    $text = (string) $response->content();
    expect($text)->toContain('fieldtypes/');
    expect($text)->not->toContain('tags/');
});

it('respects token limit from config', function () {
    config(['statamic-boost.max_token_limit' => 500]);

    $tool = app(SearchDocs::class);

    $request = new Request([
        'queries' => ['text'],
        'token_limit' => 99999,
    ]);

    $response = $tool->handle($request);

    $text = (string) $response->content();
    expect(strlen($text))->toBeLessThanOrEqual(500 * 4 + 500);
});

it('has the correct name', function () {
    $tool = app(SearchDocs::class);

    expect($tool->name())->toBe('search-docs');
});

it('has a description', function () {
    $tool = app(SearchDocs::class);

    expect($tool->description())->not->toBeEmpty();
});

it('defines the expected schema', function () {
    $tool = app(SearchDocs::class);

    $array = $tool->toArray();

    expect($array['inputSchema']['properties'])->toHaveKey('queries');
    expect($array['inputSchema']['properties'])->toHaveKey('collection');
    expect($array['inputSchema']['properties'])->toHaveKey('token_limit');
});

it('indexes available collections from fixtures', function () {
    $index = app(DocIndex::class);

    $collections = $index->collections();

    expect($collections)->toContain('fieldtypes');
    expect($collections)->toContain('tags');
});
