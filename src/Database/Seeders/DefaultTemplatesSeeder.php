<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Database\Seeders;

use A6e6s\FilamentPageBuilder\Models\SectionTemplate;
use A6e6s\FilamentPageBuilder\SectionTemplates\SectionTemplateRegistry;
use Illuminate\Database\Seeder;

class DefaultTemplatesSeeder extends Seeder
{
    /**
     * Seed the default templates from the registry.
     */
    public function run(): void
    {
        $templates = SectionTemplateRegistry::getAllTemplates();
        $groupLabels = SectionTemplateRegistry::getGroupLabels();

        foreach ($templates as $groupKey => $groupTemplates) {
            foreach ($groupTemplates as $template) {
                SectionTemplate::updateOrCreate(
                    ['slug' => $template['id']],
                    [
                        'name' => $template['name'],
                        'description' => $template['description'] ?? null,
                        'group' => $groupKey,
                        'icon' => $template['icon'] ?? null,
                        'fields' => $template['fields'] ?? [],
                        'default_data' => $this->generateDefaultData($template['fields'] ?? []),
                        'is_global' => true,
                        'is_active' => true,
                        'sort_order' => 0,
                    ]
                );
            }
        }

        $this->command->info('Default page builder templates seeded successfully.');
    }

    /**
     * Generate default data from field definitions.
     */
    protected function generateDefaultData(array $fields): array
    {
        $data = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'text';
            
            if (isset($field['default'])) {
                $data[$name] = $field['default'];
            } else {
                $data[$name] = match ($type) {
                    'toggle' => false,
                    'repeater' => [],
                    'number' => 0,
                    default => '',
                };
            }
        }

        return $data;
    }
}
