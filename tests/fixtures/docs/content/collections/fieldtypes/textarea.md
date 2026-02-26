---
title: Textarea
description: A multi-line text input field.
intro: The textarea fieldtype is a multi-line text input for longer text content.
id: def-456
---
## Overview

The textarea fieldtype provides a multi-line text input for longer pieces of content that don't require rich text formatting.

## Configuration

| Option | Description |
|--------|-------------|
| `placeholder` | Placeholder text shown when empty |
| `character_limit` | Maximum number of characters allowed |
| `rows` | Number of visible text rows |

## Data Structure

The textarea fieldtype stores a simple string value, which may include newlines.

```yaml
description: |
  This is a multi-line
  description of the article.
```

## Templating

```html
{{ description }}
```
