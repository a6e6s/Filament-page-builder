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

                return $this->wrapSection($section, $rendered);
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
     * Wrap a section with visibility classes and container.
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

        return "<div class=\"{$classString}\"{$idAttr}>\n{$content}\n</div>\n";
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
