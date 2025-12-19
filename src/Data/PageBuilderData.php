<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Data;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use JsonSerializable;

/**
 * Root Data Transfer Object for the entire PageBuilder state.
 */
class PageBuilderData implements Arrayable, JsonSerializable
{
    public const VERSION = '1.0';

    /**
     * @param  Collection<int, SectionData>  $sections
     */
    public function __construct(
        public Collection $sections,
        public string $version = self::VERSION,
        public ?string $updatedAt = null,
    ) {
        $this->updatedAt ??= now()->toIso8601String();
    }

    /**
     * Create an empty PageBuilder data structure.
     */
    public static function empty(): static
    {
        return new static(
            sections: collect(),
        );
    }

    /**
     * Create from a JSON string.
     */
    public static function fromJson(string $json): static
    {
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return static::empty();
        }

        return static::fromArray($data);
    }

    /**
     * Create from an array.
     */
    public static function fromArray(array $array): static
    {
        // Handle legacy format (direct array of sections)
        if (isset($array[0]) && isset($array[0]['template_id'])) {
            $sections = collect($array)->map(fn (array $section) => SectionData::fromArray($section));

            return new static(sections: $sections);
        }

        // Handle new format with meta wrapper
        $sections = collect($array['sections'] ?? [])
            ->map(fn (array $section) => SectionData::fromArray($section));

        return new static(
            sections: $sections,
            version: $array['meta']['version'] ?? self::VERSION,
            updatedAt: $array['meta']['updated_at'] ?? null,
        );
    }

    /**
     * Add a section to the builder.
     */
    public function addSection(SectionData $section): static
    {
        $section->order = $this->sections->count();
        $this->sections->push($section);
        $this->touch();

        return $this;
    }

    /**
     * Remove a section by ID.
     */
    public function removeSection(string $id): static
    {
        $this->sections = $this->sections
            ->reject(fn (SectionData $section) => $section->id === $id)
            ->values();

        $this->reorderSections();
        $this->touch();

        return $this;
    }

    /**
     * Move a section to a new position.
     */
    public function moveSection(string $id, int $newOrder): static
    {
        $section = $this->sections->first(fn (SectionData $s) => $s->id === $id);

        if (! $section) {
            return $this;
        }

        $this->sections = $this->sections
            ->reject(fn (SectionData $s) => $s->id === $id)
            ->values();

        $section->order = $newOrder;

        // Insert at new position
        $before = $this->sections->slice(0, $newOrder);
        $after = $this->sections->slice($newOrder);

        $this->sections = $before->push($section)->concat($after)->values();

        $this->reorderSections();
        $this->touch();

        return $this;
    }

    /**
     * Get a section by ID.
     */
    public function getSection(string $id): ?SectionData
    {
        return $this->sections->first(fn (SectionData $section) => $section->id === $id);
    }

    /**
     * Update a section's data.
     */
    public function updateSection(string $id, array $data): static
    {
        $section = $this->getSection($id);

        if ($section) {
            $section->updateData($data);
            $this->touch();
        }

        return $this;
    }

    /**
     * Get sections sorted by order.
     * 
     * @return Collection<int, SectionData>
     */
    public function getSortedSections(): Collection
    {
        return $this->sections->sortBy('order')->values();
    }

    /**
     * Reorder all sections sequentially.
     */
    protected function reorderSections(): void
    {
        $this->sections->each(function (SectionData $section, int $index) {
            $section->order = $index;
        });
    }

    /**
     * Update the timestamp.
     */
    protected function touch(): void
    {
        $this->updatedAt = now()->toIso8601String();
    }

    /**
     * Convert to array for storage.
     */
    public function toArray(): array
    {
        return [
            'sections' => $this->getSortedSections()
                ->map(fn (SectionData $section) => $section->toArray())
                ->all(),
            'meta' => [
                'version' => $this->version,
                'updated_at' => $this->updatedAt,
            ],
        ];
    }

    /**
     * Convert to JSON string.
     */
    public function toJson(int $options = 0): string
    {
        return json_encode($this->toArray(), $options | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Specify data for JSON serialization.
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
