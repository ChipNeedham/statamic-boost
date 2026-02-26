---
title: Text
description: A basic text input field.
intro: The text fieldtype is a simple text input for short strings of text.
id: abc-123
---
## Overview

The text fieldtype is a simple text input for short strings of text. It's great for titles, names, and other small pieces of content.

## Configuration

You can configure the text fieldtype with the following options:

| Option | Description |
|--------|-------------|
| `placeholder` | Placeholder text shown when empty |
| `character_limit` | Maximum number of characters allowed |
| `prepend` | Text to display before the input |
| `append` | Text to display after the input |

## Data Structure

The text fieldtype stores a simple string value.

```yaml
title: My Article Title
```

## Templating

Use it in your Antlers templates:

```html
{{ title }}
```
