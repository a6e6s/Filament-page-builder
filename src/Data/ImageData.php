<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Data;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\Storage;
use JsonSerializable;

/**
 * Data Transfer Object for image references in section data.
 */
class ImageData implements Arrayable, JsonSerializable
{
    public function __construct(
        public string $path,
        public string $alt = '',
        public string $disk = 'public',
        public ?int $width = null,
        public ?int $height = null,
    ) {}

    /**
     * Create from an array.
     */
    public static function fromArray(array $array): static
    {
        return new static(
            path: $array['path'],
            alt: $array['alt'] ?? '',
            disk: $array['disk'] ?? 'public',
            width: $array['width'] ?? null,
            height: $array['height'] ?? null,
        );
    }

    /**
     * Get the full URL to the image.
     */
    public function getUrl(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /**
     * Check if the image exists.
     */
    public function exists(): bool
    {
        return Storage::disk($this->disk)->exists($this->path);
    }

    /**
     * Convert to array.
     */
    public function toArray(): array
    {
        return [
            'path' => $this->path,
            'alt' => $this->alt,
            'disk' => $this->disk,
            'width' => $this->width,
            'height' => $this->height,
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
