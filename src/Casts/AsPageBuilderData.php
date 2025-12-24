<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Cast for PageBuilder data that works with Filament forms.
 * 
 * This cast handles both reading and writing of PageBuilder JSON data,
 * making it compatible with Livewire/Filament form editing.
 * 
 * For frontend rendering, use the RenderedPageBuilderBlocks cast instead,
 * or call the PageBuilderRenderer manually.
 * 
 * Usage in your model:
 * 
 * ```php
 * use A6e6s\FilamentPageBuilder\Casts\AsPageBuilderData;
 * 
 * protected $casts = [
 *     'content' => AsPageBuilderData::class,
 * ];
 * ```
 */
class AsPageBuilderData implements CastsAttributes
{
    /**
     * Transform the attribute from the underlying model values.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     * @return array|null
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?array
    {
        if (empty($value)) {
            return [
                'sections' => [],
                'meta' => [
                    'version' => '1.0',
                    'updated_at' => now()->toIso8601String(),
                ],
            ];
        }

        $data = is_string($value) ? json_decode($value, true) : $value;

        if (!is_array($data)) {
            return [
                'sections' => [],
                'meta' => [
                    'version' => '1.0',
                    'updated_at' => now()->toIso8601String(),
                ],
            ];
        }

        // Ensure proper structure
        if (!isset($data['sections'])) {
            // Handle legacy format (direct array of sections)
            if (isset($data[0]) && isset($data[0]['template_id'])) {
                $data = [
                    'sections' => $data,
                    'meta' => [
                        'version' => '1.0',
                        'updated_at' => now()->toIso8601String(),
                    ],
                ];
            } else {
                $data['sections'] = [];
            }
        }

        if (!isset($data['meta'])) {
            $data['meta'] = [
                'version' => '1.0',
                'updated_at' => now()->toIso8601String(),
            ];
        }

        // Sanitize sections to ensure all data objects have at least one property
        // This prevents Livewire serialization issues with empty objects
        $sections = array_map(function ($section, $index) {
            if (!isset($section['data']) || empty($section['data'])) {
                $section['data'] = ['_initialized' => true];
            }
            if (!isset($section['visibility'])) {
                $section['visibility'] = [
                    'desktop' => true,
                    'tablet' => true,
                    'mobile' => true,
                ];
            }
            // Ensure order property exists
            if (!isset($section['order'])) {
                $section['order'] = $index;
            }
            // Ensure background properties exist (for backward compatibility)
            if (!isset($section['background_type'])) {
                $section['background_type'] = '';
            }
            if (!isset($section['background_color'])) {
                $section['background_color'] = '#ffffff';
            }
            if (!isset($section['background_gradient'])) {
                $section['background_gradient'] = '';
            }
            if (!isset($section['background_image'])) {
                $section['background_image'] = '';
            }
            if (!isset($section['background_size'])) {
                $section['background_size'] = 'cover';
            }
            if (!isset($section['background_position'])) {
                $section['background_position'] = 'center';
            }
            if (!isset($section['background_overlay'])) {
                $section['background_overlay'] = false;
            }
            if (!isset($section['background_video'])) {
                $section['background_video'] = '';
            }
            if (!isset($section['background_video_fallback'])) {
                $section['background_video_fallback'] = '';
            }
            return $section;
        }, $data['sections'] ?? [], array_keys($data['sections'] ?? []));

        // Sort sections by order to ensure correct display order
        usort($sections, function ($a, $b) {
            return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
        });

        $data['sections'] = $sections;

        return $data;
    }

    /**
     * Transform the attribute to its underlying model values.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     * @return string|null
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (is_array($value)) {
            // DEBUG: Log what we're receiving
            \Log::debug('AsPageBuilderData::set() - Received value:', [
                'sections_count' => count($value['sections'] ?? []),
                'first_section' => $value['sections'][0] ?? null,
            ]);

            // Clean up and normalize sections before saving
            if (isset($value['sections']) && is_array($value['sections'])) {
                // Sort sections by order first
                usort($value['sections'], function ($a, $b) {
                    return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                });

                // Normalize order values and clean up _initialized
                $value['sections'] = array_map(function ($section, $index) {
                    // Remove the _initialized placeholder
                    if (isset($section['data']['_initialized'])) {
                        unset($section['data']['_initialized']);
                    }
                    // Ensure order is set to the current index (0-based)
                    $section['order'] = $index;
                    return $section;
                }, $value['sections'], array_keys($value['sections']));
            }

            $jsonResult = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            // DEBUG: Log what we're saving
            \Log::debug('AsPageBuilderData::set() - Saving JSON:', [
                'json_length' => strlen($jsonResult),
                'has_background_type' => str_contains($jsonResult, 'background_type'),
            ]);

            return $jsonResult;
        }

        if (is_string($value)) {
            \Log::debug('AsPageBuilderData::set() - Received STRING value:', [
                'length' => strlen($value),
                'has_background_type' => str_contains($value, 'background_type'),
                'preview' => substr($value, 0, 500),
            ]);

            // Validate it's valid JSON
            json_decode($value);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $value;
            }
        }

        \Log::debug('AsPageBuilderData::set() - Unknown value type:', [
            'type' => gettype($value),
        ]);

        return null;
    }
}
