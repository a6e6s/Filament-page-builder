<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Validation;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Validator for PageBuilder JSON data structure.
 */
class PageBuilderValidator
{
    /**
     * Validation rules for the root structure.
     */
    public static function rootRules(): array
    {
        return [
            'sections' => ['required', 'array'],
            'sections.*' => ['required', 'array'],
            'meta' => ['sometimes', 'array'],
            'meta.version' => ['sometimes', 'string'],
            'meta.updated_at' => ['sometimes', 'string', 'date'],
        ];
    }

    /**
     * Validation rules for a single section.
     */
    public static function sectionRules(): array
    {
        return [
            'id' => ['required', 'string', 'max:255'],
            'template_id' => ['required', 'string', 'max:255'],
            'template_group' => ['nullable', 'string', 'max:100'],
            'order' => ['required', 'integer', 'min:0'],
            'data' => ['required', 'array'],
            'html_override' => ['nullable', 'string', 'max:1000000'], // ~1MB limit
            'visibility' => ['sometimes', 'array'],
            'visibility.desktop' => ['sometimes', 'boolean'],
            'visibility.tablet' => ['sometimes', 'boolean'],
            'visibility.mobile' => ['sometimes', 'boolean'],
            'custom_classes' => ['nullable', 'string', 'max:1000'],
            'created_at' => ['nullable', 'string', 'date'],
            'updated_at' => ['nullable', 'string', 'date'],
        ];
    }

    /**
     * Validation rules for image data within sections.
     */
    public static function imageRules(): array
    {
        return [
            'path' => ['required', 'string', 'max:500'],
            'alt' => ['nullable', 'string', 'max:500'],
            'disk' => ['nullable', 'string', 'max:50'],
            'width' => ['nullable', 'integer', 'min:1'],
            'height' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Validate the entire PageBuilder data structure.
     *
     * @param  array|string  $data  The data to validate (array or JSON string)
     * @return array The validated data
     *
     * @throws ValidationException
     */
    public static function validate(array|string $data): array
    {
        if (is_string($data)) {
            $data = json_decode($data, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    'json' => ['Invalid JSON format: ' . json_last_error_msg()],
                ]);
            }
        }

        // Handle legacy format (direct array of sections)
        if (static::isLegacyFormat($data)) {
            $data = [
                'sections' => $data,
                'meta' => ['version' => '1.0'],
            ];
        }

        // Validate root structure
        $validator = Validator::make($data, static::rootRules());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Validate each section
        foreach ($data['sections'] as $index => $section) {
            static::validateSection($section, $index);
        }

        return $data;
    }

    /**
     * Validate a single section.
     *
     * @throws ValidationException
     */
    public static function validateSection(array $section, int $index = 0): array
    {
        $validator = Validator::make($section, static::sectionRules());

        if ($validator->fails()) {
            $errors = [];
            foreach ($validator->errors()->toArray() as $field => $messages) {
                $errors["sections.{$index}.{$field}"] = $messages;
            }
            throw ValidationException::withMessages($errors);
        }

        // Validate nested images in data
        static::validateNestedImages($section['data'], "sections.{$index}.data");

        return $section;
    }

    /**
     * Recursively validate image objects in data.
     *
     * @throws ValidationException
     */
    protected static function validateNestedImages(array $data, string $prefix): void
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                // Check if this looks like an image object
                if (isset($value['path']) && (isset($value['disk']) || isset($value['alt']))) {
                    $validator = Validator::make($value, static::imageRules());

                    if ($validator->fails()) {
                        $errors = [];
                        foreach ($validator->errors()->toArray() as $field => $messages) {
                            $errors["{$prefix}.{$key}.{$field}"] = $messages;
                        }
                        throw ValidationException::withMessages($errors);
                    }
                } else {
                    // Recursively check nested arrays
                    static::validateNestedImages($value, "{$prefix}.{$key}");
                }
            }
        }
    }

    /**
     * Check if data is in legacy format (direct array of sections).
     */
    protected static function isLegacyFormat(array $data): bool
    {
        return isset($data[0]) && is_array($data[0]) && isset($data[0]['template_id']);
    }

    /**
     * Sanitize HTML override content.
     */
    public static function sanitizeHtmlOverride(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return null;
        }

        // Remove potentially dangerous tags/attributes
        // This is a basic sanitizer - consider using a library like HTMLPurifier for production
        $dangerous = [
            '/<script\b[^>]*>(.*?)<\/script>/is',
            '/<iframe\b[^>]*>(.*?)<\/iframe>/is',
            '/on\w+\s*=\s*["\'][^"\']*["\']/i',
            '/javascript\s*:/i',
        ];

        return preg_replace($dangerous, '', $html);
    }

    /**
     * Create Laravel validation rules for use in Filament forms.
     */
    public static function filamentRules(): array
    {
        return [
            'json',
            function (string $attribute, mixed $value, \Closure $fail) {
                try {
                    $data = is_string($value) ? json_decode($value, true) : $value;
                    
                    if ($data === null && is_string($value)) {
                        $fail('The :attribute must be valid JSON.');
                        return;
                    }

                    // Empty array is valid
                    if (empty($data)) {
                        return;
                    }

                    static::validate($data);
                } catch (ValidationException $e) {
                    $fail($e->getMessage());
                }
            },
        ];
    }
}
