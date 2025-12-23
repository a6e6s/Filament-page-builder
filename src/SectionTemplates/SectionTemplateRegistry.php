<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\SectionTemplates;

use A6e6s\FilamentPageBuilder\Models\SectionTemplate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * Registry for managing section templates.
 * 
 * Templates are organized by Flowbite's categories:
 * - Marketing: Hero, CTA, Features, Content, Testimonials, Pricing, Newsletter
 * - Application: Headers, Footers, Navigation
 * - Publisher: Blog, Team, Portfolio
 * - E-commerce: Products, Categories
 */
class SectionTemplateRegistry
{
    /**
     * Get all available section templates grouped by category (Flowbite-based).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function getTemplates(): array
    {
        return [
            // ========================================
            // MARKETING - Hero Sections
            // ========================================
            'hero' => [
                [
                    'id' => 'flowbite-hero-default',
                    'name' => 'Default Hero',
                    'description' => 'Flowbite default hero with heading, CTA buttons, and optional image',
                    'icon' => 'heroicon-o-rectangle-group',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'We invest in the world\'s potential'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value.'],
                        ['name' => 'cta_primary_text', 'type' => 'text', 'label' => 'Primary Button', 'default' => 'Get started'],
                        ['name' => 'cta_primary_url', 'type' => 'text', 'label' => 'Primary URL', 'default' => '#'],
                        ['name' => 'cta_secondary_text', 'type' => 'text', 'label' => 'Secondary Button', 'default' => 'Learn more'],
                        ['name' => 'cta_secondary_url', 'type' => 'text', 'label' => 'Secondary URL', 'default' => '#'],
                        ['name' => 'dark_mode', 'type' => 'toggle', 'label' => 'Dark Mode', 'default' => false],
                    ],
                ],
                [
                    'id' => 'flowbite-hero-visual',
                    'name' => 'Visual Hero',
                    'description' => 'Hero section with image on the right side',
                    'icon' => 'heroicon-o-photo',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Payments tool for software companies'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'From checkout to global sales tax compliance, companies around the world use Flowbite to simplify their payment stack.'],
                        ['name' => 'image', 'type' => 'image', 'label' => 'Hero Image', 'default' => 'https://flowbite.s3.amazonaws.com/blocks/marketing-ui/hero/phone-mockup.png'],
                        ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Get started'],
                        ['name' => 'cta_url', 'type' => 'text', 'label' => 'Button URL', 'default' => '#'],
                        [
                            'name' => 'features',
                            'type' => 'repeater',
                            'label' => 'Feature List',
                            'fields' => [
                                ['name' => 'text', 'type' => 'text', 'label' => 'Feature'],
                            ]
                        ],
                    ],
                ],
                [
                    'id' => 'flowbite-hero-video',
                    'name' => 'Video Hero',
                    'description' => 'Hero with background video or video embed',
                    'icon' => 'heroicon-o-play-circle',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'We invest in the world\'s potential'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Here at Flowbite we focus on markets where technology and innovation can unlock value.'],
                        ['name' => 'video_url', 'type' => 'text', 'label' => 'Video URL (YouTube/Vimeo)', 'default' => 'https://www.youtube.com/watch?v=kRlbbKZIMFU&pp=ugUHEgVlbi1VUw%3D%3D'],
                        ['name' => 'video_thumbnail', 'type' => 'image', 'label' => 'Video Thumbnail'],
                        ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Get started'],
                        ['name' => 'cta_url', 'type' => 'text', 'label' => 'Button URL', 'default' => '#'],
                    ],
                ],
            ],

            // ========================================
            // MARKETING - Features
            // ========================================
            'features' => [
                [
                    'id' => 'flowbite-features-default',
                    'name' => 'Feature List',
                    'description' => 'Flowbite feature list with icons and descriptions',
                    'icon' => 'heroicon-o-check-badge',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Designed for business teams like yours'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value.'],
                        [
                            'name' => 'features',
                            'type' => 'repeater',
                            'label' => 'Features',
                            'fields' => [
                                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                                ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                                [
                                    'name' => 'icon',
                                    'type' => 'select',
                                    'label' => 'Icon',
                                    'options' => [
                                        'chart' => 'Chart',
                                        'rocket' => 'Rocket',
                                        'shield' => 'Shield',
                                        'users' => 'Users',
                                        'cog' => 'Settings',
                                        'lightning' => 'Lightning',
                                    ],
                                    'default' => 'chart'
                                ],
                            ]
                        ],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2 Columns', '3' => '3 Columns'], 'default' => '3'],
                    ],
                ],
                [
                    'id' => 'flowbite-features-cards',
                    'name' => 'Feature Cards',
                    'description' => 'Feature cards with icons in a grid layout',
                    'icon' => 'heroicon-o-squares-2x2',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Our features'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Explore the whole collection of open-source web components and elements built with the utility classes from Tailwind'],
                        [
                            'name' => 'features',
                            'type' => 'repeater',
                            'label' => 'Features',
                            'fields' => [
                                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                                ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                                ['name' => 'link_text', 'type' => 'text', 'label' => 'Link Text', 'default' => 'Learn more'],
                                ['name' => 'link_url', 'type' => 'text', 'label' => 'Link URL', 'default' => '#'],
                            ]
                        ],
                    ],
                ],
                [
                    'id' => 'flowbite-features-comparison',
                    'name' => 'Feature Comparison',
                    'description' => 'Side-by-side feature comparison with image',
                    'icon' => 'heroicon-o-arrows-right-left',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Work with tools you already use'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description', 'default' => 'Deliver great service experiences fast - without the complexity of traditional ITSM solutions.'],
                        ['name' => 'image', 'type' => 'image', 'label' => 'Image', 'default' => 'https://flowbite.s3.amazonaws.com/blocks/marketing-ui/features/feature-office-1.png'],
                        ['name' => 'image_position', 'type' => 'select', 'label' => 'Image Position', 'options' => ['left' => 'Left', 'right' => 'Right'], 'default' => 'left'],
                        [
                            'name' => 'features',
                            'type' => 'repeater',
                            'label' => 'Features',
                            'fields' => [
                                ['name' => 'text', 'type' => 'text', 'label' => 'Feature'],
                            ]
                        ],
                        ['name' => 'cta_text', 'type' => 'text', 'label' => 'CTA Text', 'default' => 'Get started'],
                        ['name' => 'cta_url', 'type' => 'text', 'label' => 'CTA URL', 'default' => '#'],
                    ],
                ],
            ],

            // ========================================
            // MARKETING - Content Sections
            // ========================================
            'content' => [
                [
                    'id' => 'flowbite-content-heading',
                    'name' => 'Heading Section',
                    'description' => 'Simple heading with optional subheading',
                    'icon' => 'heroicon-o-h1',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Our mission'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Flowbite helps you connect with friends, family and communities of people who share your interests.'],
                        ['name' => 'alignment', 'type' => 'select', 'label' => 'Alignment', 'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'], 'default' => 'center'],
                    ],
                ],
                [
                    'id' => 'flowbite-content-image-gallery',
                    'name' => 'Image Gallery',
                    'description' => 'Responsive image gallery grid',
                    'icon' => 'heroicon-o-squares-2x2',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Gallery'],
                        [
                            'name' => 'images',
                            'type' => 'repeater',
                            'label' => 'Images',
                            'fields' => [
                                ['name' => 'image', 'type' => 'image', 'label' => 'Image URL'],
                                ['name' => 'alt', 'type' => 'text', 'label' => 'Alt Text'],
                            ]
                        ],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2', '3' => '3', '4' => '4'], 'default' => '3'],
                    ],
                ],
                [
                    'id' => 'flowbite-content-stats',
                    'name' => 'Statistics',
                    'description' => 'Key statistics with numbers',
                    'icon' => 'heroicon-o-chart-bar',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Trusted by teams worldwide'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Our rigorous security and compliance standards are at the heart of all we do.'],
                        [
                            'name' => 'stats',
                            'type' => 'repeater',
                            'label' => 'Statistics',
                            'fields' => [
                                ['name' => 'number', 'type' => 'text', 'label' => 'Number', 'default' => '73M+'],
                                ['name' => 'label', 'type' => 'text', 'label' => 'Label', 'default' => 'Developers'],
                            ]
                        ],
                        ['name' => 'dark_mode', 'type' => 'toggle', 'label' => 'Dark Mode', 'default' => true],
                    ],
                ],
            ],

            // ========================================
            // MARKETING - CTA Sections
            // ========================================
            'cta' => [
                [
                    'id' => 'flowbite-cta-default',
                    'name' => 'Default CTA',
                    'description' => 'Flowbite call-to-action with heading and buttons',
                    'icon' => 'heroicon-o-megaphone',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Start your free trial today'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Try Flowbite Platform for 30 days. No credit card required.'],
                        ['name' => 'cta_primary_text', 'type' => 'text', 'label' => 'Primary Button', 'default' => 'Free trial for 30 days'],
                        ['name' => 'cta_primary_url', 'type' => 'text', 'label' => 'Primary URL', 'default' => '#'],
                        ['name' => 'cta_secondary_text', 'type' => 'text', 'label' => 'Secondary Button', 'default' => 'Learn more'],
                        ['name' => 'cta_secondary_url', 'type' => 'text', 'label' => 'Secondary URL', 'default' => '#'],
                        ['name' => 'dark_mode', 'type' => 'toggle', 'label' => 'Dark Background', 'default' => true],
                    ],
                ],
                [
                    'id' => 'flowbite-cta-newsletter',
                    'name' => 'Newsletter CTA',
                    'description' => 'Email subscription call-to-action',
                    'icon' => 'heroicon-o-envelope',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Sign up for our newsletter'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Stay up to date with the roadmap progress, announcements and exclusive discounts.'],
                        ['name' => 'button_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Subscribe'],
                        ['name' => 'placeholder', 'type' => 'text', 'label' => 'Placeholder', 'default' => 'Enter your email'],
                        ['name' => 'privacy_text', 'type' => 'text', 'label' => 'Privacy Text', 'default' => 'We care about the protection of your data.'],
                        ['name' => 'privacy_link_text', 'type' => 'text', 'label' => 'Privacy Link Text', 'default' => 'Read our Privacy Policy'],
                        ['name' => 'privacy_link_url', 'type' => 'text', 'label' => 'Privacy Link URL', 'default' => '#'],
                    ],
                ],
                [
                    'id' => 'flowbite-cta-download',
                    'name' => 'Download CTA',
                    'description' => 'App download with store buttons',
                    'icon' => 'heroicon-o-arrow-down-tray',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Get the Flowbite app'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Available on iOS and Android, start using Flowbite today.'],
                        ['name' => 'apple_url', 'type' => 'text', 'label' => 'App Store URL', 'default' => '#'],
                        ['name' => 'google_url', 'type' => 'text', 'label' => 'Play Store URL', 'default' => '#'],
                        ['name' => 'image', 'type' => 'image', 'label' => 'Phone Mockup Image'],
                    ],
                ],
            ],

            // ========================================
            // MARKETING - Pricing
            // ========================================
            'pricing' => [
                [
                    'id' => 'flowbite-pricing-cards',
                    'name' => 'Pricing Cards',
                    'description' => 'Flowbite pricing table with feature list',
                    'icon' => 'heroicon-o-credit-card',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Designed for business teams like yours'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value.'],
                        [
                            'name' => 'plans',
                            'type' => 'repeater',
                            'label' => 'Pricing Plans',
                            'fields' => [
                                ['name' => 'name', 'type' => 'text', 'label' => 'Plan Name'],
                                ['name' => 'description', 'type' => 'text', 'label' => 'Description'],
                                ['name' => 'price', 'type' => 'text', 'label' => 'Price'],
                                ['name' => 'period', 'type' => 'text', 'label' => 'Period', 'default' => '/month'],
                                ['name' => 'features', 'type' => 'textarea', 'label' => 'Features (one per line)'],
                                ['name' => 'cta_text', 'type' => 'text', 'label' => 'Button Text', 'default' => 'Get started'],
                                ['name' => 'highlighted', 'type' => 'toggle', 'label' => 'Highlight this plan'],
                            ]
                        ],
                    ],
                ],
                [
                    'id' => 'flowbite-pricing-comparison',
                    'name' => 'Pricing Comparison Table',
                    'description' => 'Detailed pricing comparison with feature matrix',
                    'icon' => 'heroicon-o-table-cells',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Compare plans'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Find the perfect plan for your needs.'],
                        [
                            'name' => 'plans',
                            'type' => 'repeater',
                            'label' => 'Plans',
                            'fields' => [
                                ['name' => 'name', 'type' => 'text', 'label' => 'Name'],
                                ['name' => 'price', 'type' => 'text', 'label' => 'Price'],
                            ]
                        ],
                        [
                            'name' => 'features',
                            'type' => 'repeater',
                            'label' => 'Feature Rows',
                            'fields' => [
                                ['name' => 'name', 'type' => 'text', 'label' => 'Feature Name'],
                                ['name' => 'values', 'type' => 'text', 'label' => 'Values (comma separated: yes,no,yes)'],
                            ]
                        ],
                    ],
                ],
            ],

            // ========================================
            // MARKETING - Testimonials
            // ========================================
            'testimonials' => [
                [
                    'id' => 'flowbite-testimonials-cards',
                    'name' => 'Testimonial Cards',
                    'description' => 'Customer testimonials in card format',
                    'icon' => 'heroicon-o-chat-bubble-bottom-center-text',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Testimonials'],
                        [
                            'name' => 'testimonials',
                            'type' => 'repeater',
                            'label' => 'Testimonials',
                            'fields' => [
                                ['name' => 'quote', 'type' => 'textarea', 'label' => 'Quote'],
                                ['name' => 'author_name', 'type' => 'text', 'label' => 'Author Name'],
                                ['name' => 'author_role', 'type' => 'text', 'label' => 'Author Role'],
                                ['name' => 'author_company', 'type' => 'text', 'label' => 'Company'],
                                ['name' => 'author_avatar', 'type' => 'image', 'label' => 'Avatar'],
                                ['name' => 'rating', 'type' => 'select', 'label' => 'Rating', 'options' => ['5' => '5 Stars', '4' => '4 Stars', '3' => '3 Stars'], 'default' => '5'],
                            ]
                        ],
                    ],
                ],
                [
                    'id' => 'flowbite-testimonials-blockquote',
                    'name' => 'Blockquote Testimonial',
                    'description' => 'Large blockquote style testimonial',
                    'icon' => 'heroicon-o-document-text',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'quote', 'type' => 'textarea', 'label' => 'Quote', 'default' => 'Flowbite is just awesome. It contains tons of predesigned components and pages starting from login screen to complex dashboard.'],
                        ['name' => 'author_name', 'type' => 'text', 'label' => 'Author Name', 'default' => 'Micheal Gough'],
                        ['name' => 'author_role', 'type' => 'text', 'label' => 'Role', 'default' => 'CEO at Google'],
                        ['name' => 'author_avatar', 'type' => 'image', 'label' => 'Avatar'],
                        ['name' => 'dark_mode', 'type' => 'toggle', 'label' => 'Dark Mode', 'default' => false],
                    ],
                ],
            ],

            // ========================================
            // PUBLISHER - Team Sections
            // ========================================
            'team' => [
                [
                    'id' => 'flowbite-team-grid',
                    'name' => 'Team Grid',
                    'description' => 'Team members in a grid with social links',
                    'icon' => 'heroicon-o-user-group',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Our team'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Explore the whole collection of open-source web components and elements built with the utility classes from Tailwind.'],
                        [
                            'name' => 'members',
                            'type' => 'repeater',
                            'label' => 'Team Members',
                            'fields' => [
                                ['name' => 'name', 'type' => 'text', 'label' => 'Name'],
                                ['name' => 'role', 'type' => 'text', 'label' => 'Role'],
                                ['name' => 'photo', 'type' => 'image', 'label' => 'Photo'],
                                ['name' => 'bio', 'type' => 'textarea', 'label' => 'Bio'],
                                ['name' => 'twitter', 'type' => 'text', 'label' => 'Twitter URL'],
                                ['name' => 'linkedin', 'type' => 'text', 'label' => 'LinkedIn URL'],
                                ['name' => 'github', 'type' => 'text', 'label' => 'GitHub URL'],
                            ]
                        ],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2', '3' => '3', '4' => '4'], 'default' => '4'],
                    ],
                ],
                [
                    'id' => 'flowbite-team-cards',
                    'name' => 'Team Cards',
                    'description' => 'Team members with detailed cards',
                    'icon' => 'heroicon-o-identification',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Meet our team'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading'],
                        [
                            'name' => 'members',
                            'type' => 'repeater',
                            'label' => 'Team Members',
                            'fields' => [
                                ['name' => 'name', 'type' => 'text', 'label' => 'Name'],
                                ['name' => 'role', 'type' => 'text', 'label' => 'Role'],
                                ['name' => 'photo', 'type' => 'image', 'label' => 'Photo'],
                                ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                            ]
                        ],
                    ],
                ],
            ],

            // ========================================
            // PUBLISHER - Blog / Articles
            // ========================================
            'blog' => [
                [
                    'id' => 'flowbite-blog-cards',
                    'name' => 'Blog Cards',
                    'description' => 'Blog post cards with image and excerpt',
                    'icon' => 'heroicon-o-newspaper',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Our blog'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading', 'default' => 'Latest news and articles from our team.'],
                        [
                            'name' => 'posts',
                            'type' => 'repeater',
                            'label' => 'Blog Posts',
                            'fields' => [
                                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                                ['name' => 'excerpt', 'type' => 'textarea', 'label' => 'Excerpt'],
                                ['name' => 'image', 'type' => 'image', 'label' => 'Featured Image'],
                                ['name' => 'category', 'type' => 'text', 'label' => 'Category'],
                                ['name' => 'date', 'type' => 'text', 'label' => 'Date'],
                                ['name' => 'author_name', 'type' => 'text', 'label' => 'Author'],
                                ['name' => 'url', 'type' => 'text', 'label' => 'Link URL'],
                            ]
                        ],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2', '3' => '3'], 'default' => '3'],
                    ],
                ],
            ],

            // ========================================
            // MARKETING - FAQ
            // ========================================
            'faq' => [
                [
                    'id' => 'flowbite-faq-accordion',
                    'name' => 'FAQ Accordion',
                    'description' => 'Frequently asked questions with accordion',
                    'icon' => 'heroicon-o-question-mark-circle',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Frequently asked questions'],
                        ['name' => 'subheading', 'type' => 'textarea', 'label' => 'Subheading'],
                        [
                            'name' => 'questions',
                            'type' => 'repeater',
                            'label' => 'Questions',
                            'fields' => [
                                ['name' => 'question', 'type' => 'text', 'label' => 'Question'],
                                ['name' => 'answer', 'type' => 'textarea', 'label' => 'Answer'],
                            ]
                        ],
                    ],
                ],
                [
                    'id' => 'flowbite-faq-grid',
                    'name' => 'FAQ Grid',
                    'description' => 'FAQ in a grid layout',
                    'icon' => 'heroicon-o-squares-2x2',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Frequently asked questions'],
                        [
                            'name' => 'questions',
                            'type' => 'repeater',
                            'label' => 'Questions',
                            'fields' => [
                                ['name' => 'question', 'type' => 'text', 'label' => 'Question'],
                                ['name' => 'answer', 'type' => 'textarea', 'label' => 'Answer'],
                            ]
                        ],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['1' => '1', '2' => '2'], 'default' => '2'],
                    ],
                ],
            ],

            // ========================================
            // APPLICATION - Headers & Footers
            // ========================================
            'footer' => [
                [
                    'id' => 'flowbite-footer-default',
                    'name' => 'Default Footer',
                    'description' => 'Flowbite footer with columns and social links',
                    'icon' => 'heroicon-o-bars-3-bottom-left',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'logo', 'type' => 'image', 'label' => 'Logo'],
                        ['name' => 'logo_text', 'type' => 'text', 'label' => 'Logo Text', 'default' => 'Flowbite'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                        [
                            'name' => 'columns',
                            'type' => 'repeater',
                            'label' => 'Link Columns',
                            'fields' => [
                                ['name' => 'title', 'type' => 'text', 'label' => 'Column Title'],
                                ['name' => 'links', 'type' => 'textarea', 'label' => 'Links (format: Label|URL, one per line)'],
                            ]
                        ],
                        ['name' => 'copyright', 'type' => 'text', 'label' => 'Copyright', 'default' => '© 2024 Flowbite™. All Rights Reserved.'],
                        ['name' => 'social_facebook', 'type' => 'text', 'label' => 'Facebook URL'],
                        ['name' => 'social_twitter', 'type' => 'text', 'label' => 'Twitter URL'],
                        ['name' => 'social_github', 'type' => 'text', 'label' => 'GitHub URL'],
                        ['name' => 'social_linkedin', 'type' => 'text', 'label' => 'LinkedIn URL'],
                    ],
                ],
                [
                    'id' => 'flowbite-footer-simple',
                    'name' => 'Simple Footer',
                    'description' => 'Simple footer with logo, links and copyright',
                    'icon' => 'heroicon-o-minus',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'logo', 'type' => 'image', 'label' => 'Logo'],
                        [
                            'name' => 'links',
                            'type' => 'repeater',
                            'label' => 'Links',
                            'fields' => [
                                ['name' => 'label', 'type' => 'text', 'label' => 'Label'],
                                ['name' => 'url', 'type' => 'text', 'label' => 'URL'],
                            ]
                        ],
                        ['name' => 'copyright', 'type' => 'text', 'label' => 'Copyright', 'default' => '© 2024 Flowbite™. All Rights Reserved.'],
                    ],
                ],
            ],

            // ========================================
            // E-COMMERCE - Products
            // ========================================
            'ecommerce' => [
                [
                    'id' => 'flowbite-products-grid',
                    'name' => 'Product Grid',
                    'description' => 'E-commerce product grid with cards',
                    'icon' => 'heroicon-o-shopping-bag',
                    'thumbnail' => null,
                    'fields' => [
                        ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'default' => 'Our Products'],
                        [
                            'name' => 'products',
                            'type' => 'repeater',
                            'label' => 'Products',
                            'fields' => [
                                ['name' => 'name', 'type' => 'text', 'label' => 'Product Name'],
                                ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                                ['name' => 'price', 'type' => 'text', 'label' => 'Price'],
                                ['name' => 'original_price', 'type' => 'text', 'label' => 'Original Price (for sale)'],
                                ['name' => 'image', 'type' => 'image', 'label' => 'Product Image'],
                                ['name' => 'rating', 'type' => 'select', 'label' => 'Rating', 'options' => ['5' => '5', '4' => '4', '3' => '3', '2' => '2', '1' => '1'], 'default' => '5'],
                                ['name' => 'badge', 'type' => 'text', 'label' => 'Badge (e.g., "Sale", "New")'],
                                ['name' => 'url', 'type' => 'text', 'label' => 'Product URL'],
                            ]
                        ],
                        ['name' => 'columns', 'type' => 'select', 'label' => 'Columns', 'options' => ['2' => '2', '3' => '3', '4' => '4'], 'default' => '4'],
                    ],
                ],
            ],

            // ========================================
            // CUSTOM - For user-created templates
            // ========================================
            'custom' => [],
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
     * Get group display names (Flowbite categories).
     *
     * @return array<string, string>
     */
    public static function getGroupLabels(): array
    {
        return [
            // Marketing
            'hero' => '🚀 Hero Sections',
            'features' => '✨ Features',
            'content' => '📝 Content',
            'cta' => '📢 Call to Action',
            'pricing' => '💰 Pricing',
            'testimonials' => '💬 Testimonials',
            'faq' => '❓ FAQ',

            // Publisher
            'team' => '👥 Team',
            'blog' => '📰 Blog',

            // Application
            'footer' => '🔻 Footer',

            // E-commerce
            'ecommerce' => '🛒 E-commerce',

            // Custom
            'custom' => '🎨 Custom Sections',
            'my-templates' => '📁 My Templates',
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
