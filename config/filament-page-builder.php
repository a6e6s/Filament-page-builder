<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Section Groups
    |--------------------------------------------------------------------------
    |
    | These are the default section groups that will be available in the
    | PageBuilder component sidebar.
    |
    */
    'default_groups' => [
        'hero',
        'features',
        'team',
        'pricing',
        'testimonials',
        'cta',
        'content',
        'footer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Sections Table
    |--------------------------------------------------------------------------
    |
    | The database table name for storing user-created custom sections.
    |
    */
    'custom_sections_table' => 'page_builder_templates',

    /*
    |--------------------------------------------------------------------------
    | Enable Code Editor
    |--------------------------------------------------------------------------
    |
    | Whether to enable the code editor by default for all PageBuilder
    | instances. Can be overridden per-instance.
    |
    */
    'enable_code_editor' => false,

    /*
    |--------------------------------------------------------------------------
    | Render Cache
    |--------------------------------------------------------------------------
    |
    | Configure caching for rendered PageBuilder content. When enabled, the
    | rendered HTML output will be cached to improve performance.
    |
    */
    'render_cache' => [
        'enabled' => false,
        'ttl' => 3600, // Cache time-to-live in seconds (1 hour)
    ],

    /*
    |--------------------------------------------------------------------------
    | Fallback Template
    |--------------------------------------------------------------------------
    |
    | When a section template view is not found, the renderer will use
    | a fallback. Set to 'default' to use built-in HTML generator, or
    | specify a view name to use a custom fallback view.
    |
    */
    'fallback_template' => 'default',
];
