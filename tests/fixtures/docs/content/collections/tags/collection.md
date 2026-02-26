---
title: Collection Tag
description: Loop through entries in a collection.
intro: The collection tag is used to loop through entries in one or more collections.
id: ghi-789
---
## Overview

The collection tag is the primary way to fetch and loop through entries in your Statamic collections. It supports filtering, sorting, pagination, and scoping.

## Basic Usage

```html
{{ collection:articles }}
    <h2>{{ title }}</h2>
    <p>{{ intro }}</p>
{{ /collection:articles }}
```

## Parameters

| Parameter | Description |
|-----------|-------------|
| `from` | The collection handle(s) to fetch from |
| `limit` | Maximum number of entries |
| `sort` | Field and direction to sort by |
| `filter` | Conditions to filter entries |

## Filtering

You can filter entries using conditions:

```html
{{ collection:articles :title:contains="Laravel" }}
    {{ title }}
{{ /collection:articles }}
```

## Pagination

Add pagination to your collection loops:

```html
{{ collection:articles paginate="10" as="entries" }}
    {{ entries }}
        <h2>{{ title }}</h2>
    {{ /entries }}

    {{ paginate }}
        {{ if prev_page }}<a href="{{ prev_page }}">Previous</a>{{ /if }}
        {{ if next_page }}<a href="{{ next_page }}">Next</a>{{ /if }}
    {{ /paginate }}
{{ /collection:articles }}
```

## Scoping

Use scoping to avoid variable conflicts:

```html
{{ collection:articles as="entries" }}
    {{ entries }}
        {{ title }}
    {{ /entries }}
{{ /collection:articles }}
```
