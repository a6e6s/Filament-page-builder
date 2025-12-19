<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\SectionTemplates;

use Illuminate\Support\Collection;

/**
 * Registry for managing section templates.
 */
class SectionTemplateRegistry
{
    /**
     * Get all available section templates grouped by category.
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
     * Get a single template by ID.
     *
     * @return array<string, mixed>|null
     */
    public static function getTemplate(string $id): ?array
    {
        foreach (static::getTemplates() as $group => $templates) {
            foreach ($templates as $template) {
                if ($template['id'] === $id) {
                    $template['group'] = $group;
                    return $template;
                }
            }
        }

        return null;
    }

    /**
     * Get default data for a template.
     *
     * @return array<string, mixed>
     */
    public static function getDefaultData(string $templateId): array
    {
        $template = static::getTemplate($templateId);

        if (!$template) {
            return [];
        }

        $data = [];

        foreach ($template['fields'] ?? [] as $field) {
            if (isset($field['default'])) {
                $data[$field['name']] = $field['default'];
            } elseif ($field['type'] === 'repeater') {
                $data[$field['name']] = [];
            } else {
                $data[$field['name']] = '';
            }
        }

        return $data;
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
        ];
    }
}
