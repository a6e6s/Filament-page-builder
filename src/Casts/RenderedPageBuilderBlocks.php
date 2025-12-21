<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Casts;

use A6e6s\FilamentPageBuilder\Rendering\PageBuilderRenderer;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

/**
 * Cast that renders PageBuilder JSON blocks to HTML.
 * 
 * Usage in your model:
 * 
 * ```php
 * use A6e6s\FilamentPageBuilder\Casts\RenderedPageBuilderBlocks;
 * 
 * protected $casts = [
 *     'content' => RenderedPageBuilderBlocks::class,
 * ];
 * ```
 * 
 * Then in your Blade view:
 * {{ $page->content }}
 */
class RenderedPageBuilderBlocks implements CastsAttributes
{
    /**
     * Transform the attribute from the underlying model values.
     *
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     * @return HtmlString
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): HtmlString
    {
        if (empty($value)) {
            return new HtmlString('');
        }

        $data = is_string($value) ? json_decode($value, true) : $value;

        if (!is_array($data)) {
            return new HtmlString('');
        }

        // Check if caching is enabled
        $cacheEnabled = config('filament-page-builder.render_cache.enabled', false);
        $cacheTtl = config('filament-page-builder.render_cache.ttl', 3600);

        if ($cacheEnabled && $model->exists) {
            $cacheKey = "page-builder:{$model->getTable()}:{$model->getKey()}:{$key}";
            
            return cache()->remember($cacheKey, $cacheTtl, function () use ($data) {
                return $this->renderBlocks($data);
            });
        }

        return $this->renderBlocks($data);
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
        if ($value instanceof HtmlString) {
            // If someone tries to set an HtmlString, we can't reverse it
            // So we return the existing value
            return $attributes[$key] ?? null;
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        if (is_string($value)) {
            // Validate it's valid JSON
            json_decode($value);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Render the blocks to HTML.
     */
    protected function renderBlocks(array $data): HtmlString
    {
        $renderer = app(PageBuilderRenderer::class);
        return $renderer->render($data);
    }
}
