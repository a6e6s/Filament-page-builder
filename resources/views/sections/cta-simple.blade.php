@php
/**
 * Simple CTA Section Template
 * 
 * Available variables:
 * @var array $data - Section data (heading, description, cta_text, cta_url, background_color)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$heading = $data['heading'] ?? 'Ready to Get Started?';
$description = $data['description'] ?? '';
$ctaText = $data['cta_text'] ?? 'Get Started';
$ctaUrl = $data['cta_url'] ?? '#';
$bgColor = $data['background_color'] ?? '#4f46e5';
@endphp

<section class="py-16 lg:py-20 px-4" style="background-color: {{ $bgColor }}">
    <div class="container mx-auto max-w-4xl text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
            {{ $heading }}
        </h2>
        
        @if($description)
            <p class="text-lg text-white/80 mb-8 max-w-2xl mx-auto">
                {{ $description }}
            </p>
        @endif
        
        @if($ctaText)
            <a href="{{ $ctaUrl }}" 
               class="inline-block px-8 py-4 bg-white text-gray-900 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                {{ $ctaText }}
            </a>
        @endif
    </div>
</section>
