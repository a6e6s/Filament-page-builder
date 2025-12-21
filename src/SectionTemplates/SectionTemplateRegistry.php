<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\SectionTemplates;

use A6e6s\FilamentPageBuilder\Models\SectionTemplate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * Registry for managing section templates.
 */
class SectionTemplateRegistry
{
    /**
     * Get all available section templates grouped by category (hardcoded only).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function getTemplates(): array
    {
        return [
            'hero' => [
                [
                    'id' => 'hero-centered',
                    'name' => 'Centered Hero',
                    'description' => 'A centered hero section with heading, subheading, and CTA',
                    'icon' => 'heroicon-o-rectangle-group',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Welcome to Our Site'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Building the future together'],
                        ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Get Started'],
                        ['name' => 'cta_url', 'type' => 'text', 'label' => 'Button URL', 'default' => '#'],
                        ['name' => 'background_color', 'type' => 'color', 'label' => 'Background Color', 'default' => '#1a1a2e'],
                    ],
                ],
                [
                    'id' => 'hero-split',
                    'name' => 'Split Hero',
                    'description' => 'Hero with image on one side and content on the other',
                    'icon' => 'heroicon-o-view-columns',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Grow Your Business'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description', 'default' => 'Lorem ipsum dolor sit amet'],
                        ['name' => 'image', 'type' => 'image', 'label' => 'Image'],
                        ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Learn More'],
                        ['name' => 'cta_url', 'type' => 'text', 'label' => 'Button URL', 'default' => '#'],
                    ],
                ],
            ],
            'features' => [
                [
                    'id' => 'features-grid',
                    'name' => 'Features Grid',
                    'description' => 'A grid of feature cards with icons',
                    'icon' => 'heroicon-o-squares-2x2',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Section Title', 'default' => 'Our Features'],
                        ['name' => 'subtitle', 'type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Everything you need'],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2', '3' => '3', '4' => '4'], 'default' => '3'],
                        ['name' => 'features', 'type' => 'repeater', 'label' => 'Features', 'fields' => [
                            ['name' => 'icon', 'type' => 'text', 'label' => 'Icon'],
                            ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                            ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                        ]],
                    ],
                ],
                [
                    'id' => 'features-alternating',
                    'name' => 'Alternating Features',
                    'description' => 'Features with alternating image and text layout',
                    'icon' => 'heroicon-o-arrow-path',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Section Title', 'default' => 'How It Works'],
                        ['name' => 'items', 'type' => 'repeater', 'label' => 'Items', 'fields' => [
                            ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                            ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                            ['name' => 'image', 'type' => 'image', 'label' => 'Image'],
                        ]],
                    ],
                ],
            ],
            'team' => [
                [
                    'id' => 'team-grid',
                    'name' => 'Team Grid',
                    'description' => 'Display team members in a grid layout',
                    'icon' => 'heroicon-o-user-group',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Section Title', 'default' => 'Meet Our Team'],
                        ['name' => 'subtitle', 'type' => 'textarea', 'label' => 'Subtitle', 'default' => 'The people behind the magic'],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2', '3' => '3', '4' => '4'], 'default' => '3'],
                        ['name' => 'members', 'type' => 'repeater', 'label' => 'Team Members', 'fields' => [
                            ['name' => 'name', 'type' => 'text', 'label' => 'Name'],
                            ['name' => 'role', 'type' => 'text', 'label' => 'Role'],
                            ['name' => 'photo', 'type' => 'image', 'label' => 'Photo'],
                            ['name' => 'bio', 'type' => 'textarea', 'label' => 'Bio'],
                        ]],
                    ],
                ],
            ],
            'pricing' => [
                [
                    'id' => 'pricing-cards',
                    'name' => 'Pricing Cards',
                    'description' => 'Display pricing plans in card format',
                    'icon' => 'heroicon-o-currency-dollar',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Section Title', 'default' => 'Pricing Plans'],
                        ['name' => 'subtitle', 'type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Choose the plan that works for you'],
                        ['name' => 'plans', 'type' => 'repeater', 'label' => 'Plans', 'fields' => [
                            ['name' => 'name', 'type' => 'text', 'label' => 'Plan Name'],
                            ['name' => 'price', 'type' => 'text', 'label' => 'Price'],
                            ['name' => 'period', 'type' => 'text', 'label' => 'Period', 'default' => '/month'],
                            ['name' => 'features', 'type' => 'textarea', 'label' => 'Features (one per line)'],
                            ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text'],
                            ['name' => 'highlighted', 'type' => 'toggle', 'label' => 'Highlighted'],
                        ]],
                    ],
                ],
            ],
            'testimonials' => [
                [
                    'id' => 'testimonials-carousel',
                    'name' => 'Testimonials Carousel',
                    'description' => 'Customer testimonials in a carousel',
                    'icon' => 'heroicon-o-chat-bubble-left-right',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Section Title', 'default' => 'What Our Clients Say'],
                        ['name' => 'testimonials', 'type' => 'repeater', 'label' => 'Testimonials', 'fields' => [
                            ['name' => 'quote', 'type' => 'textarea', 'label' => 'Quote'],
                            ['name' => 'author', 'type' => 'text', 'label' => 'Author Name'],
                            ['name' => 'role', 'type' => 'text', 'label' => 'Author Role'],
                            ['name' => 'avatar', 'type' => 'image', 'label' => 'Avatar'],
                        ]],
                    ],
                ],
            ],
            'cta' => [
                [
                    'id' => 'cta-simple',
                    'name' => 'Simple CTA',
                    'description' => 'A simple call-to-action section',
                    'icon' => 'heroicon-o-megaphone',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Ready to Get Started?'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description', 'default' => 'Join thousands of satisfied customers today.'],
                        ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Start Free Trial'],
                        ['name' => 'cta_url', 'type' => 'text', 'label' => 'Button URL', 'default' => '#'],
                        ['name' => 'background_color', 'type' => 'color', 'label' => 'Background Color', 'default' => '#4f46e5'],
                    ],
                ],
                [
                    'id' => 'cta-newsletter',
                    'name' => 'Newsletter CTA',
                    'description' => 'Newsletter subscription call-to-action',
                    'icon' => 'heroicon-o-envelope',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Subscribe to Our Newsletter'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description', 'default' => 'Get the latest updates delivered to your inbox.'],
                        ['name' => 'button_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Subscribe'],
                        ['name' => 'placeholder', 'type' => 'text', 'label' => 'Input Placeholder', 'default' => 'Enter your email'],
                    ],
                ],
            ],
            'content' => [
                [
                    'id' => 'content-text',
                    'name' => 'Text Block',
                    'description' => 'A simple rich text content block',
                    'icon' => 'heroicon-o-document-text',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'content', 'type' => 'richtext', 'label' => 'Content'],
                        ['name' => 'max_width', 'type' => 'select', 'label' => 'Max Width', 'options' => ['full' => 'Full', 'xl' => 'Extra Large', 'lg' => 'Large', 'md' => 'Medium'], 'default' => 'lg'],
                    ],
                ],
                [
                    'id' => 'content-image-text',
                    'name' => 'Image + Text',
                    'description' => 'Image alongside text content',
                    'icon' => 'heroicon-o-photo',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'image', 'type' => 'image', 'label' => 'Image'],
                        ['name' => 'image_position', 'type' => 'select', 'label' => 'Image Position', 'options' => ['left' => 'Left', 'right' => 'Right'], 'default' => 'left'],
                        ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['name' => 'content', 'type' => 'richtext', 'label' => 'Content'],
                    ],
                ],
            ],
            'footer' => [
                [
                    'id' => 'footer-simple',
                    'name' => 'Simple Footer',
                    'description' => 'A simple footer with links and copyright',
                    'icon' => 'heroicon-o-bars-3-bottom-left',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'logo', 'type' => 'image', 'label' => 'Logo'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                        ['name' => 'copyright', 'type' => 'text', 'label' => 'Copyright Text', 'default' => '© 2024 Your Company. All rights reserved.'],
                        ['name' => 'links', 'type' => 'repeater', 'label' => 'Links', 'fields' => [
                            ['name' => 'label', 'type' => 'text', 'label' => 'Label'],
                            ['name' => 'url', 'type' => 'text', 'label' => 'URL'],
                        ]],
                    ],
                ],
            ],
        ];
    }

    /**
     * Alias for getTemplates (for seeder compatibility).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function getAllTemplates(): array
    {
        return static::getTemplates();
    }

    /**
     * Get all templates including database templates for a specific user.
     *
     * @param  int|null  $userId  User ID for filtering user-specific templates
     * @param  array<string>  $groups  Groups to filter
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function getTemplatesWithDatabase(?int $userId = null, array $groups = []): array
    {
        // Start with hardcoded templates
        $templates = empty($groups) 
            ? static::getTemplates() 
            : static::getTemplatesForGroups($groups);

        // Check if database table exists
        if (!static::databaseTableExists()) {
            return $templates;
        }

        // Load templates from database
        $query = SectionTemplate::active();
        
        if ($userId) {
            $query->forUser($userId);
        } else {
            $query->global();
        }

        if (!empty($groups)) {
            $query->inGroups($groups);
        }

        $dbTemplates = $query->orderBy('sort_order')->orderBy('name')->get();

        // Merge database templates into the array
        foreach ($dbTemplates as $dbTemplate) {
            $group = $dbTemplate->group;
            
            if (!isset($templates[$group])) {
                $templates[$group] = [];
            }

            // Don't add if a template with the same ID already exists
            $exists = collect($templates[$group])->contains('id', $dbTemplate->slug);
            
            if (!$exists) {
                $templates[$group][] = $dbTemplate->toTemplateArray();
            }
        }

        return $templates;
    }

    /**
     * Get templates for specific groups only.
     *
     * @param  array<string>  $groups
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function getTemplatesForGroups(array $groups): array
    {
        if (empty($groups)) {
            return static::getTemplates();
        }

        $allTemplates = static::getTemplates();
        $filtered = [];

        foreach ($groups as $group) {
            if (isset($allTemplates[$group])) {
                $filtered[$group] = $allTemplates[$group];
            }
        }

        return $filtered;
    }

    /**
     * Get a single template by ID (checks both hardcoded and database).
     *
     * @return array<string, mixed>|null
     */
    public static function getTemplate(string $id, ?int $userId = null): ?array
    {
        // First check hardcoded templates
        foreach (static::getTemplates() as $group => $templates) {
            foreach ($templates as $template) {
                if ($template['id'] === $id) {
                    $template['group'] = $group;
                    return $template;
                }
            }
        }

        // Check database templates
        if (static::databaseTableExists()) {
            $query = SectionTemplate::active()->where('slug', $id);
            
            if ($userId) {
                $query->forUser($userId);
            }

            $dbTemplate = $query->first();
            
            if ($dbTemplate) {
                $template = $dbTemplate->toTemplateArray();
                $template['group'] = $dbTemplate->group;
                return $template;
            }
        }

        return null;
    }

    /**
     * Get default data for a template.
     *
     * @return array<string, mixed>
     */
    public static function getDefaultData(string $templateId, ?int $userId = null): array
    {
        $template = static::getTemplate($templateId, $userId);

        if (!$template) {
            return [];
        }

        $data = [];

        foreach ($template['fields'] ?? [] as $field) {
            if (isset($field['default'])) {
                $data[$field['name']] = $field['default'];
            } elseif ($field['type'] === 'repeater') {
                $data[$field['name']] = [];
            } elseif ($field['type'] === 'toggle') {
                $data[$field['name']] = false;
            } else {
                $data[$field['name']] = '';
            }
        }

        return $data;
    }

    /**
     * Save a section as a new custom template.
     *
     * @param  array<string, mixed>  $sectionData  The section data
     * @param  string  $name  Template name
     * @param  string  $group  Template group
     * @param  int|null  $userId  User ID (null for global templates)
     * @param  string|null  $description  Optional description
     * @return SectionTemplate|null
     */
    public static function saveAsTemplate(
        array $sectionData,
        string $name,
        string $group = 'custom',
        ?int $userId = null,
        ?string $description = null
    ): ?SectionTemplate {
        if (!static::databaseTableExists()) {
            return null;
        }

        // Get the original template to copy field definitions
        $originalTemplate = static::getTemplate($sectionData['template_id'] ?? '', $userId);
        
        return SectionTemplate::create([
            'user_id' => $userId,
            'name' => $name,
            'description' => $description,
            'group' => $group,
            'icon' => $originalTemplate['icon'] ?? null,
            'fields' => $originalTemplate['fields'] ?? [],
            'default_data' => $sectionData['data'] ?? [],
            'is_global' => $userId === null,
            'is_active' => true,
        ]);
    }

    /**
     * Delete a custom template.
     *
     * @param  string  $slug  Template slug
     * @param  int|null  $userId  User ID for ownership check
     * @return bool
     */
    public static function deleteTemplate(string $slug, ?int $userId = null): bool
    {
        if (!static::databaseTableExists()) {
            return false;
        }

        $query = SectionTemplate::where('slug', $slug);
        
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->delete() > 0;
    }

    /**
     * Get group display names.
     *
     * @return array<string, string>
     */
    public static function getGroupLabels(): array
    {
        return [
            'hero' => 'Hero Sections',
            'features' => 'Features',
            'team' => 'Team',
            'pricing' => 'Pricing',
            'testimonials' => 'Testimonials',
            'cta' => 'Call to Action',
            'content' => 'Content',
            'footer' => 'Footer',
            'custom' => 'Custom Sections',
            'my-templates' => 'My Templates',
        ];
    }

    /**
     * Check if the database table exists.
     */
    protected static function databaseTableExists(): bool
    {
        try {
            return Schema::hasTable('page_builder_templates');
        } catch (\Exception $e) {
            return false;
        }
    }
}
