<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Data;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;
use JsonSerializable;

/**
 * Data Transfer Object for a single section block.
 */
class SectionData implements Arrayable, JsonSerializable
{
    public function __construct(
        public string $id,
        public string $templateId,
        public ?string $templateGroup,
        public int $order,
        public array $data,
        public ?string $htmlOverride = null,
        public ?VisibilityData $visibility = null,
        public string $customClasses = '',
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
    ) {
        $this->visibility ??= new VisibilityData();
        $this->createdAt ??= now()->toIso8601String();
        $this->updatedAt ??= now()->toIso8601String();
    }

    /**
     * Create a new section with a generated UUID.
     */
    public static function create(
        string $templateId,
        ?string $templateGroup = null,
        array $data = [],
        int $order = 0,
    ): static {
        return new static(
            id: (string) Str::uuid(),
            templateId: $templateId,
            templateGroup: $templateGroup,
            order: $order,
            data: $data,
        );
    }

    /**
     * Create from an array (e.g., from JSON decode).
     */
    public static function fromArray(array $array): static
    {
        return new static(
            id: $array['id'] ?? (string) Str::uuid(),
            templateId: $array['template_id'],
            templateGroup: $array['template_group'] ?? null,
            order: (int) ($array['order'] ?? 0),
            data: $array['data'] ?? [],
            htmlOverride: $array['html_override'] ?? null,
            visibility: isset($array['visibility']) 
                ? VisibilityData::fromArray($array['visibility']) 
                : null,
            customClasses: $array['custom_classes'] ?? '',
            createdAt: $array['created_at'] ?? null,
            updatedAt: $array['updated_at'] ?? null,
        );
    }

    /**
     * Check if this section uses a custom HTML override.
     */
    public function hasHtmlOverride(): bool
    {
        return $this->htmlOverride !== null && $this->htmlOverride !== '';
    }

    /**
     * Update the section data.
     */
    public function updateData(array $data): static
    {
        $this->data = array_merge($this->data, $data);
        $this->updatedAt = now()->toIso8601String();

        return $this;
    }

    /**
     * Set the HTML override (code mode).
     */
    public function setHtmlOverride(?string $html): static
    {
        $this->htmlOverride = $html;
        $this->updatedAt = now()->toIso8601String();

        return $this;
    }

    /**
     * Convert to array for storage.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'template_id' => $this->templateId,
            'template_group' => $this->templateGroup,
            'order' => $this->order,
            'data' => $this->data,
            'html_override' => $this->htmlOverride,
            'visibility' => $this->visibility->toArray(),
            'custom_classes' => $this->customClasses,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    /**
     * Specify data for JSON serialization.
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
