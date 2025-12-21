<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Components;

use A6e6s\FilamentPageBuilder\Data\PageBuilderData;
use A6e6s\FilamentPageBuilder\SectionTemplates\SectionTemplateRegistry;
use A6e6s\FilamentPageBuilder\Validation\PageBuilderValidator;
use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Validation\ValidationException;


class PageBuilder extends Field
{
    protected string $view = 'filament-page-builder::components.page-builder';

    /**
     * Available section groups to display in the sidebar.
     * 
     * @var array<string>|Closure
     */
    protected array|Closure $groups = [];

    /**
     * Whether users can create and save custom sections.
     */
    protected bool|Closure $allowCustomSections = false;

    /**
     * Whether to enable the code editor mode.
     */
    protected bool|Closure $withCodeEditor = false;

    /**
     * Whether to show the preview mode toggle.
     */
    protected bool|Closure $previewMode = true;

    /**
     * Set the available section groups.
     * 
     * @param  array<string>|Closure  $groups
     */
    public function groups(array|Closure $groups): static
    {
        $this->groups = $groups;

        return $this;
    }

    /**
     * Get the available section groups.
     * 
     * @return array<string>
     */
    public function getGroups(): array
    {
        return $this->evaluate($this->groups);
    }

    /**
     * Enable or disable custom sections.
     */
    public function allowCustomSections(bool|Closure $condition = true): static
    {
        $this->allowCustomSections = $condition;

        return $this;
    }

    /**
     * Check if custom sections are allowed.
     */
    public function getAllowCustomSections(): bool
    {
        return (bool) $this->evaluate($this->allowCustomSections);
    }

    /**
     * Enable or disable the code editor.
     */
    public function withCodeEditor(bool|Closure $condition = true): static
    {
        $this->withCodeEditor = $condition;

        return $this;
    }

    /**
     * Check if the code editor is enabled.
     */
    public function getWithCodeEditor(): bool
    {
        return (bool) $this->evaluate($this->withCodeEditor);
    }

    /**
     * Enable or disable preview mode.
     */
    public function previewMode(bool|Closure $condition = true): static
    {
        $this->previewMode = $condition;

        return $this;
    }

    /**
     * Check if preview mode is enabled.
     */
    public function getPreviewMode(): bool
    {
        return (bool) $this->evaluate($this->previewMode);
    }

    /**
     * Get available section templates based on configured groups.
     * Includes both hardcoded and database templates.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function getTemplates(): array
    {
        $groups = $this->getGroups();
        $userId = auth()->id();

        // Use templates with database integration
        return SectionTemplateRegistry::getTemplatesWithDatabase($userId, $groups);
    }

    /**
     * Get display labels for template groups.
     *
     * @return array<string, string>
     */
    public function getGroupLabels(): array
    {
        return SectionTemplateRegistry::getGroupLabels();
    }

    /**
     * Get the PageBuilderData from the current state.
     */
    public function getPageBuilderData(): PageBuilderData
    {
        $state = $this->getState();

        if (is_string($state)) {
            return PageBuilderData::fromJson($state);
        }

        if (is_array($state)) {
            return PageBuilderData::fromArray($state);
        }

        return PageBuilderData::empty();
    }

    /**
     * Get the default state for this component.
     * Returns an empty array that will be stored as JSON.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Default to empty PageBuilder structure
        $this->default(PageBuilderData::empty()->toArray());

        // Ensure the state is always treated as an array/JSON
        $this->afterStateHydrated(function (PageBuilder $component, $state): void {
            if (is_string($state) && $state !== '') {
                $decoded = json_decode($state, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $component->state($decoded);
                } else {
                    $component->state(PageBuilderData::empty()->toArray());
                }
            } elseif (is_null($state) || $state === '' || $state === []) {
                $component->state(PageBuilderData::empty()->toArray());
            }
        });

        // Dehydrate state to JSON string for storage
        $this->dehydrateStateUsing(function ($state): ?string {
            if (is_array($state)) {
                // Normalize through PageBuilderData to ensure consistent structure
                $data = PageBuilderData::fromArray($state);
                return $data->toJson();
            }

            return $state;
        });

        // Add validation rules using a custom validator
        $this->rule(static function (): \Closure {
            return static function (string $attribute, mixed $value, \Closure $fail): void {
                try {
                    $data = is_string($value) ? json_decode($value, true) : $value;
                    
                    // Empty or null is valid
                    if (empty($data) || (isset($data['sections']) && empty($data['sections']))) {
                        return;
                    }

                    PageBuilderValidator::validate($data);
                } catch (ValidationException $e) {
                    foreach ($e->errors() as $field => $messages) {
                        foreach ($messages as $message) {
                            $fail($message);
                        }
                    }
                } catch (\Exception $e) {
                    $fail('Invalid page builder data: ' . $e->getMessage());
                }
            };
        });
    }
}
