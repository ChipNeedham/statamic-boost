---
title: Nav Tag
description: Build navigation from a navigation structure.
intro: The nav tag renders navigation trees from your navigations.
id: jkl-012
---
## Overview

The nav tag renders navigation trees from your defined navigations. It supports multi-level nesting and provides access to page data.

## Basic Usage

```html
{{ nav:main }}
    <a href="{{ url }}">{{ title }}</a>
{{ /nav:main }}
```

## Nested Navigation

```html
{{ nav:main }}
    <li>
        <a href="{{ url }}">{{ title }}</a>
        {{ if children }}
            <ul>
                {{ *recursive children* }}
            </ul>
        {{ /if }}
    </li>
{{ /nav:main }}
```

## Parameters

| Parameter | Description |
|-----------|-------------|
| `handle` | The navigation handle |
| `max_depth` | Maximum depth level to render |
| `from` | Start from a specific page URL |
