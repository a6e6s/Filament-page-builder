<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Concerns;

use A6e6s\FilamentPageBuilder\SectionTemplates\SectionTemplateRegistry;

/**
 * Trait that adds template management Livewire actions.
 * 
 * Add this trait to your Filament page or Livewire component to enable
 * the "Save as Template" functionality in the PageBuilder.
 */
trait HasPageBuilderActions
{
    /**
     * Save a section as a new custom template.
     *
     * @param  array  $sectionData  The section data to save
     * @param  string  $name  Template name
     * @param  string  $group  Template group
     * @param  string|null  $description  Optional description
     * @return array  Result with success status and template data
     */
    public function saveAsTemplate(array $sectionData, string $name, string $group = 'custom', ?string $description = null): array
    {
        try {
            $userId = auth()->id();

            $template = SectionTemplateRegistry::saveAsTemplate(
                $sectionData,
                $name,
                $group,
                $userId,
                $description
            );

            if (!$template) {
                return [
                    'success' => false,
                    'message' => 'The template management feature is not available. Please run the database migrations.',
                ];
            }

            return [
                'success' => true,
                'message' => 'Template saved successfully!',
                'template' => $template->toTemplateArray(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to save template: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Delete a custom template.
     *
     * @param  string  $slug  Template slug
     * @return array  Result with success status
     */
    public function deleteTemplate(string $slug): array
    {
        try {
            $userId = auth()->id();
            $deleted = SectionTemplateRegistry::deleteTemplate($slug, $userId);

            if (!$deleted) {
                return [
                    'success' => false,
                    'message' => 'Template not found or you do not have permission to delete it.',
                ];
            }

            return [
                'success' => true,
                'message' => 'Template deleted successfully!',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete template: ' . $e->getMessage(),
            ];
        }
    }
}
