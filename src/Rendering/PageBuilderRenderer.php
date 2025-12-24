<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Rendering;

use A6e6s\FilamentPageBuilder\SectionTemplates\SectionTemplateRegistry;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;

/**
 * Service for rendering PageBuilder blocks to HTML.
 */
class PageBuilderRenderer
{
    /**
     * Render an array of blocks to HTML.
     *
     * @param  array  $data  PageBuilder data structure with 'sections' key
     * @return HtmlString
     */
    public function render(array $data): HtmlString
    {
        // Handle both new format (with 'sections' key) and old format (direct array)
        $sections = $data['sections'] ?? $data;

        if (!is_array($sections)) {
            return new HtmlString('');
        }

        // Sort sections by order
        usort($sections, fn($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

        $html = '';

        foreach ($sections as $section) {
            $html .= $this->renderSection($section);
        }

        return new HtmlString($html);
    }

    /**
     * Render a single section to HTML.
     *
     * @param  array  $section
     * @return string
     */
    public function renderSection(array $section): string
    {
        // Check if section has HTML override
        if (!empty($section['html_override'])) {
            return $this->wrapSection($section, $section['html_override']);
        }

        $templateId = $section['template_id'] ?? $section['template'] ?? null;

        if (!$templateId) {
            return $this->renderFallback('No template ID specified');
        }

        // Get section data
        $sectionData = $section['data'] ?? [];
        $visibility = $section['visibility'] ?? ['desktop' => true, 'tablet' => true, 'mobile' => true];
        $customClasses = $section['custom_classes'] ?? '';

        // Try to render using a Blade view
        $viewName = $this->getViewName($templateId);

        if (View::exists($viewName)) {
            try {
                $rendered = View::make($viewName, [
                    'data' => $sectionData,
                    'section' => $section,
                    'visibility' => $visibility,
                    'customClasses' => $customClasses,
                ])->render();

                // Blade views handle their own background, so use simple wrapper
                return $this->wrapSectionSimple($section, $rendered);
            } catch (\Throwable $e) {
                return $this->renderFallback("Error rendering template: {$templateId} - {$e->getMessage()}");
            }
        }

        // Fallback: render using default HTML generator
        return $this->renderDefault($section);
    }

    /**
     * Get the view name for a template ID.
     *
     * @param  string  $templateId
     * @return string
     */
    protected function getViewName(string $templateId): string
    {
        // Convert template ID to view path
        // e.g., "hero-centered" -> "page-builder::sections.hero-centered"
        $viewPath = str_replace(['_', ' '], '-', strtolower($templateId));

        return "filament-page-builder::sections.{$viewPath}";
    }

    /**
     * Simple wrapper for Blade views - just adds visibility classes and ID directly to the content.
     * Blade views handle their own background styling, so no wrapper div is added.
     */
    protected function wrapSectionSimple(array $section, string $content): string
    {
        $visibility = $section['visibility'] ?? ['desktop' => true, 'tablet' => true, 'mobile' => true];
        $sectionId = $section['id'] ?? '';

        $visibilityClasses = [];

        // Build visibility classes
        if (!($visibility['mobile'] ?? true)) {
            $visibilityClasses[] = 'hidden sm:block';
        }
        if (!($visibility['tablet'] ?? true)) {
            $visibilityClasses[] = 'sm:hidden lg:block';
        }
        if (!($visibility['desktop'] ?? true)) {
            $visibilityClasses[] = 'lg:hidden';
        }

        // Build attributes to inject
        $idAttr = $sectionId ? ' id="section-' . htmlspecialchars($sectionId) . '"' : '';
        $visibilityStr = implode(' ', $visibilityClasses);

        // If we have attributes to inject, add them to the first element
        if ($idAttr || !empty($visibilityClasses)) {
            // Find the first opening tag and inject attributes
            $content = preg_replace_callback(
                '/^(<[a-z]+)(\s+class="([^"]*)")?/i',
                function ($matches) use ($idAttr, $visibilityStr) {
                    $tag = $matches[1];
                    $existingClass = $matches[3] ?? '';

                    // Merge visibility classes with existing classes
                    if (!empty($visibilityStr)) {
                        $existingClass = trim($existingClass . ' ' . $visibilityStr);
                    }

                    $classAttr = $existingClass ? ' class="' . $existingClass . '"' : '';
                    return $tag . $idAttr . $classAttr;
                },
                $content,
                1
            );
        }

        return $content;
    }

    /**
     * Wrap a section with visibility classes, background styles, and container.
     */
    protected function wrapSection(array $section, string $content): string
    {
        $visibility = $section['visibility'] ?? ['desktop' => true, 'tablet' => true, 'mobile' => true];
        $customClasses = $section['custom_classes'] ?? '';
        $sectionId = $section['id'] ?? '';

        $classes = ['page-builder-section'];

        if ($customClasses) {
            $classes[] = $customClasses;
        }

        // Add visibility classes
        if (!($visibility['mobile'] ?? true)) {
            $classes[] = 'hidden sm:block';
        }
        if (!($visibility['tablet'] ?? true)) {
            $classes[] = 'sm:hidden lg:block';
        }
        if (!($visibility['desktop'] ?? true)) {
            $classes[] = 'lg:hidden';
        }

        $classString = implode(' ', $classes);
        $idAttr = $sectionId ? " id=\"section-{$sectionId}\"" : '';

        // Build background styles
        $styles = $this->buildBackgroundStyles($section);
        $styleAttr = $styles ? " style=\"{$styles}\"" : '';

        // Build video background HTML if applicable
        $videoHtml = $this->buildVideoBackgroundHtml($section);
        $overlayHtml = $this->buildOverlayHtml($section);

        return "<div class=\"{$classString}\"{$idAttr}{$styleAttr}>\n{$videoHtml}{$overlayHtml}{$content}\n</div>\n";
    }

    /**
     * Build CSS styles for section background.
     */
    protected function buildBackgroundStyles(array $section): string
    {
        $bgType = $section['background_type'] ?? '';

        if (empty($bgType) || $bgType === 'none') {
            return '';
        }

        $styles = 'position: relative;';

        switch ($bgType) {
            case 'color':
                $color = $section['background_color'] ?? '#ffffff';
                $styles .= " background-color: {$color};";
                break;

            case 'gradient':
                $gradient = $section['background_gradient'] ?? 'linear-gradient(to right, #3b82f6, #8b5cf6)';
                $styles .= " background: {$gradient};";
                break;

            case 'image':
                $image = $section['background_image'] ?? '';
                if ($image) {
                    $size = $section['background_size'] ?? 'cover';
                    $position = $section['background_position'] ?? 'center';
                    $styles .= " background-image: url('{$image}'); background-size: {$size}; background-position: {$position}; background-repeat: no-repeat;";
                }
                break;

            case 'video':
                $styles .= ' overflow: hidden;';
                break;
        }

        return $styles;
    }

    /**
     * Build HTML for video background.
     */
    protected function buildVideoBackgroundHtml(array $section): string
    {
        if (($section['background_type'] ?? '') !== 'video') {
            return '';
        }

        $video = $section['background_video'] ?? '';
        if (empty($video)) {
            return '';
        }

        $fallback = $section['background_video_fallback'] ?? '';
        $posterAttr = $fallback ? " poster=\"" . e($fallback) . "\"" : '';

        return <<<HTML
<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: 0;">
    <video autoplay muted loop playsinline style="min-width: 100%; min-height: 100%; width: auto; height: auto; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); object-fit: cover;"{$posterAttr}>
        <source src="{$video}" type="video/mp4">
    </video>
</div>
HTML;
    }

    /**
     * Build HTML for overlay.
     */
    protected function buildOverlayHtml(array $section): string
    {
        $bgType = $section['background_type'] ?? '';
        $hasOverlay = $section['background_overlay'] ?? false;

        if (!$hasOverlay || !in_array($bgType, ['image', 'video'])) {
            return '';
        }

        return '<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1;"></div>';
    }

    /**
     * Render a fallback message for missing or errored templates.
     */
    protected function renderFallback(string $message): string
    {
        if (config('app.debug')) {
            return "<!-- PageBuilder Error: {$message} -->\n";
        }

        return "<!-- Section unavailable -->\n";
    }

    /**
     * Render a section using default HTML generation.
     */
    protected function renderDefault(array $section): string
    {
        $data = $section['data'] ?? [];
        $templateId = $section['template_id'] ?? $section['template'] ?? 'unknown';
        $customClasses = $section['custom_classes'] ?? '';

        // Get template info for the section
        $template = SectionTemplateRegistry::getTemplate($templateId);
        $templateName = $template['name'] ?? $templateId;

        $html = "<section class=\"py-16 px-4 {$customClasses}\">\n";
        $html .= "    <div class=\"container mx-auto max-w-6xl\">\n";

        // Render heading
        if (!empty($data['heading'])) {
            $html .= "        <h2 class=\"text-3xl md:text-4xl font-bold text-center mb-4\">" . e($data['heading']) . "</h2>\n";
        } elseif (!empty($data['title'])) {
            $html .= "        <h2 class=\"text-3xl md:text-4xl font-bold text-center mb-4\">" . e($data['title']) . "</h2>\n";
        }

        // Render subheading
        if (!empty($data['subheading'])) {
            $html .= "        <p class=\"text-lg text-gray-600 text-center mb-8 max-w-2xl mx-auto\">" . e($data['subheading']) . "</p>\n";
        } elseif (!empty($data['subtitle'])) {
            $html .= "        <p class=\"text-lg text-gray-600 text-center mb-8 max-w-2xl mx-auto\">" . e($data['subtitle']) . "</p>\n";
        }

        // Render description
        if (!empty($data['description'])) {
            $html .= "        <p class=\"text-gray-600 text-center mb-8 max-w-3xl mx-auto\">" . e($data['description']) . "</p>\n";
        }

        // Render CTA button
        if (!empty($data['cta_text']) && !empty($data['cta_url'])) {
            $html .= "        <div class=\"text-center mt-8\">\n";
            $html .= "            <a href=\"" . e($data['cta_url']) . "\" class=\"inline-block px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-colors\">" . e($data['cta_text']) . "</a>\n";
            $html .= "        </div>\n";
        }

        // Render image if present
        if (!empty($data['image'])) {
            $imageSrc = is_array($data['image']) ? ($data['image']['url'] ?? '') : $data['image'];
            if ($imageSrc) {
                $html .= "        <div class=\"mt-8\">\n";
                $html .= "            <img src=\"" . e($imageSrc) . "\" alt=\"\" class=\"w-full max-w-4xl mx-auto rounded-lg shadow-lg\">\n";
                $html .= "        </div>\n";
            }
        }

        $html .= "    </div>\n";
        $html .= "</section>\n";

        return $this->wrapSection($section, $html);
    }
}
