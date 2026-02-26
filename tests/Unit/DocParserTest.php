<?php

use StatamicBoost\Search\DocParser;

beforeEach(function () {
    $this->parser = new DocParser;
});

it('parses frontmatter from markdown content', function () {
    $content = <<<'MD'
---
title: Test Page
description: A test page.
id: abc-123
---
Some body content here.
MD;

    $result = $this->parser->parse($content);

    expect($result['frontmatter'])->toBe([
        'title' => 'Test Page',
        'description' => 'A test page.',
        'id' => 'abc-123',
    ]);
    expect($result['title'])->toBe('Test Page');
    expect($result['body'])->toContain('Some body content here.');
});

it('handles content without frontmatter', function () {
    $content = 'Just some regular markdown content.';

    $result = $this->parser->parse($content);

    expect($result['frontmatter'])->toBe([]);
    expect($result['title'])->toBe('');
    expect($result['body'])->toBe('Just some regular markdown content.');
});

it('extracts intro text before first heading', function () {
    $content = <<<'MD'
---
title: Test
---
This is the intro paragraph.

Another intro line.

## First Section

Section content here.
MD;

    $result = $this->parser->parse($content);

    expect($result['intro'])->toBe("This is the intro paragraph.\n\nAnother intro line.");
});

it('extracts heading-based sections', function () {
    $content = <<<'MD'
---
title: Test
---
Intro text.

## Overview

Overview content here.

## Configuration

Config details here.

### Nested Heading

Nested content.
MD;

    $result = $this->parser->parse($content);

    expect($result['sections'])->toHaveCount(3);
    expect($result['sections'][0]['heading'])->toBe('Overview');
    expect($result['sections'][0]['content'])->toContain('Overview content here.');
    expect($result['sections'][1]['heading'])->toBe('Configuration');
    expect($result['sections'][1]['content'])->toContain('Config details here.');
    expect($result['sections'][2]['heading'])->toBe('Nested Heading');
    expect($result['sections'][2]['content'])->toContain('Nested content.');
});

it('handles empty content', function () {
    $result = $this->parser->parse('');

    expect($result['frontmatter'])->toBe([]);
    expect($result['title'])->toBe('');
    expect($result['intro'])->toBe('');
    expect($result['sections'])->toBe([]);
    expect($result['body'])->toBe('');
});

it('handles frontmatter with no body', function () {
    $content = <<<'MD'
---
title: Empty Page
---
MD;

    $result = $this->parser->parse($content);

    expect($result['title'])->toBe('Empty Page');
    expect($result['body'])->toBe('');
    expect($result['sections'])->toBe([]);
});
