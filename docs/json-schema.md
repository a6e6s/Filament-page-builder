# PageBuilder JSON Data Schema

## Overview

The PageBuilder component stores page content as a JSON array of section blocks. Each block represents a section on the page with its template, instance data, and optional overrides.

## Root Structure

```json
{
    "sections": [
        { /* Section Block */ },
        { /* Section Block */ },
        ...
    ],
    "meta": {
        "version": "1.0",
        "updated_at": "2024-01-15T10:30:00Z"
    }
}
```

## Section Block Structure

Each section block contains:

```json
{
    "id": "uuid-v4-unique-identifier",
    "template_id": "hero-centered",
    "template_group": "hero",
    "order": 0,
    "data": {
        "heading": "Welcome to Our Site",
        "subheading": "Building the future together",
        "cta_text": "Get Started",
        "cta_url": "/signup",
        "background_color": "#1a1a2e",
        "text_color": "#ffffff",
        "image": {
            "path": "pages/hero-bg.jpg",
            "alt": "Hero background",
            "disk": "public"
        }
    },
    "html_override": null,
    "visibility": {
        "desktop": true,
        "tablet": true,
        "mobile": true
    },
    "custom_classes": "",
    "created_at": "2024-01-15T10:30:00Z",
    "updated_at": "2024-01-15T10:30:00Z"
}
```

## Field Definitions

### Section Block Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `id` | string (UUID) | ✅ | Unique identifier for this section instance |
| `template_id` | string | ✅ | Slug/ID of the section template to use |
| `template_group` | string | ❌ | Category group (hero, team, pricing, etc.) |
| `order` | integer | ✅ | Display order (0-based index) |
| `data` | object | ✅ | Instance-specific content data |
| `html_override` | string\|null | ❌ | Custom HTML when using code mode |
| `visibility` | object | ❌ | Responsive visibility settings |
| `custom_classes` | string | ❌ | Additional CSS classes to apply |
| `created_at` | string (ISO 8601) | ❌ | When this section was added |
| `updated_at` | string (ISO 8601) | ❌ | When this section was last modified |

### Data Object Fields

The `data` object structure varies by template. Common field types:

| Field Type | Example Value | Description |
|------------|---------------|-------------|
| `text` | `"Hello World"` | Short text content |
| `textarea` | `"Long description..."` | Multi-line text |
| `richtext` | `"<p>Rich <strong>text</strong></p>"` | HTML-formatted content |
| `url` | `"https://example.com"` | URL/link |
| `color` | `"#ff5722"` | Hex color code |
| `image` | `{ path, alt, disk }` | Image reference object |
| `boolean` | `true` | Toggle/checkbox value |
| `select` | `"option_a"` | Selected option value |
| `repeater` | `[{ ... }, { ... }]` | Array of nested items |

### Image Object Structure

```json
{
    "path": "relative/path/to/image.jpg",
    "alt": "Alt text description",
    "disk": "public",
    "width": 1920,
    "height": 1080
}
```

### Visibility Object Structure

```json
{
    "desktop": true,
    "tablet": true,
    "mobile": false
}
```

## Complete Example

```json
{
    "sections": [
        {
            "id": "550e8400-e29b-41d4-a716-446655440001",
            "template_id": "hero-centered",
            "template_group": "hero",
            "order": 0,
            "data": {
                "heading": "Welcome to Acme Inc",
                "subheading": "We build amazing products",
                "cta_text": "Learn More",
                "cta_url": "/about",
                "background_image": {
                    "path": "heroes/main-bg.jpg",
                    "alt": "Abstract background",
                    "disk": "public"
                },
                "overlay_color": "#000000",
                "overlay_opacity": 0.5
            },
            "html_override": null,
            "visibility": {
                "desktop": true,
                "tablet": true,
                "mobile": true
            },
            "custom_classes": "min-h-screen",
            "created_at": "2024-01-15T10:00:00Z",
            "updated_at": "2024-01-15T10:00:00Z"
        },
        {
            "id": "550e8400-e29b-41d4-a716-446655440002",
            "template_id": "team-grid",
            "template_group": "team",
            "order": 1,
            "data": {
                "title": "Meet Our Team",
                "subtitle": "The people behind the magic",
                "columns": 3,
                "members": [
                    {
                        "name": "John Doe",
                        "role": "CEO",
                        "bio": "Visionary leader with 20 years experience",
                        "photo": {
                            "path": "team/john.jpg",
                            "alt": "John Doe",
                            "disk": "public"
                        },
                        "social": {
                            "twitter": "https://twitter.com/johndoe",
                            "linkedin": "https://linkedin.com/in/johndoe"
                        }
                    },
                    {
                        "name": "Jane Smith",
                        "role": "CTO",
                        "bio": "Tech genius and problem solver",
                        "photo": {
                            "path": "team/jane.jpg",
                            "alt": "Jane Smith",
                            "disk": "public"
                        },
                        "social": {
                            "twitter": "https://twitter.com/janesmith",
                            "github": "https://github.com/janesmith"
                        }
                    }
                ]
            },
            "html_override": null,
            "visibility": {
                "desktop": true,
                "tablet": true,
                "mobile": true
            },
            "custom_classes": "",
            "created_at": "2024-01-15T10:15:00Z",
            "updated_at": "2024-01-15T10:15:00Z"
        },
        {
            "id": "550e8400-e29b-41d4-a716-446655440003",
            "template_id": "custom-html",
            "template_group": "custom",
            "order": 2,
            "data": {},
            "html_override": "<section class=\"bg-gradient-to-r from-purple-600 to-blue-600 py-20\">\n    <div class=\"container mx-auto text-center text-white\">\n        <h2 class=\"text-4xl font-bold\">Custom Section</h2>\n        <p class=\"mt-4\">This is custom HTML content</p>\n    </div>\n</section>",
            "visibility": {
                "desktop": true,
                "tablet": true,
                "mobile": true
            },
            "custom_classes": "",
            "created_at": "2024-01-15T10:30:00Z",
            "updated_at": "2024-01-15T10:30:00Z"
        }
    ],
    "meta": {
        "version": "1.0",
        "updated_at": "2024-01-15T10:30:00Z"
    }
}
```

## Notes

1. **`html_override`**: When not null, the section renders this HTML instead of the template. Used in "code mode".

2. **`template_id`**: References a predefined template or user-saved custom template.

3. **`data`**: Structure is defined by the template's editable fields schema.

4. **Ordering**: The `order` field determines display sequence. Frontend should sort by this field.

5. **UUIDs**: Using UUIDs for `id` ensures uniqueness across sections and enables proper tracking during drag-and-drop.
