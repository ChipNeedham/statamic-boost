<?php

use StatamicBoost\Search\DocIndex;
use StatamicBoost\Search\DocSearcher;

beforeEach(function () {
    $this->index = new DocIndex(__DIR__.'/../fixtures/docs');
    $this->searcher = new DocSearcher($this->index);
});

it('finds documents matching a single query', function () {
    $results = $this->searcher->search(['text']);

    expect($results)->not->toBeEmpty();
    expect($results[0]['title'])->toBe('Text');
});

it('finds documents matching multiple queries', function () {
    $results = $this->searcher->search(['collection', 'pagination']);

    expect($results)->not->toBeEmpty();

    $titles = array_column($results, 'title');
    expect($titles)->toContain('Collection Tag');
});

it('ranks exact title matches higher', function () {
    $results = $this->searcher->search(['text']);

    $textResult = collect($results)->firstWhere('title', 'Text');
    $textareaResult = collect($results)->firstWhere('title', 'Textarea');

    expect($textResult)->not->toBeNull();
    expect($textareaResult)->not->toBeNull();
    expect($textResult['score'])->toBeGreaterThan($textareaResult['score']);
});

it('filters by collection', function () {
    $results = $this->searcher->search(['text'], 'fieldtypes');

    $collections = array_unique(array_column($results, 'collection'));
    expect($collections)->toBe(['fieldtypes']);
});

it('returns empty results for non-matching query', function () {
    $results = $this->searcher->search(['xyznonexistent']);

    expect($results)->toBe([]);
});

it('respects token limit', function () {
    $smallResults = $this->searcher->search(['text'], tokenLimit: 100);
    $largeResults = $this->searcher->search(['text'], tokenLimit: 16000);

    expect(count($smallResults))->toBeLessThanOrEqual(count($largeResults));
});

it('returns results with expected shape', function () {
    $results = $this->searcher->search(['nav']);

    expect($results)->not->toBeEmpty();
    expect($results[0])->toHaveKeys(['title', 'collection', 'path', 'score', 'content']);
    expect($results[0]['score'])->toBeGreaterThan(0);
    expect($results[0]['content'])->toBeString();
});

it('prioritizes documents where all terms match', function () {
    $results = $this->searcher->search(['collection entries']);

    expect($results)->not->toBeEmpty();
    expect($results[0]['title'])->toBe('Collection Tag');
});
