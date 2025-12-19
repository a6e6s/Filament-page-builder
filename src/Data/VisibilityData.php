<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Data;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

/**
 * Data Transfer Object for section visibility settings.
 */
class VisibilityData implements Arrayable, JsonSerializable
{
    public function __construct(
        public bool $desktop = true,
        public bool $tablet = true,
        public bool $mobile = true,
    ) {}

    /**
     * Create from an array.
     */
    public static function fromArray(array $array): static
    {
        return new static(
            desktop: (bool) ($array['desktop'] ?? true),
            tablet: (bool) ($array['tablet'] ?? true),
            mobile: (bool) ($array['mobile'] ?? true),
        );
    }

    /**
     * Check if visible on any device.
     */
    public function isVisibleAnywhere(): bool
    {
        return $this->desktop || $this->tablet || $this->mobile;
    }

    /**
     * Get Tailwind CSS classes for responsive visibility.
     */
    public function toTailwindClasses(): string
    {
        $classes = [];

        if (! $this->mobile) {
            $classes[] = 'hidden sm:block';
        }

        if (! $this->tablet) {
            $classes[] = 'sm:hidden md:block';
        }

        if (! $this->desktop) {
            $classes[] = 'lg:hidden';
        }

        return implode(' ', $classes);
    }

    /**
     * Convert to array.
     */
    public function toArray(): array
    {
        return [
            'desktop' => $this->desktop,
            'tablet' => $this->tablet,
            'mobile' => $this->mobile,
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
