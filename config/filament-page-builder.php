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
    'custom_sections_table' => 'page_builder_sections',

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
];
