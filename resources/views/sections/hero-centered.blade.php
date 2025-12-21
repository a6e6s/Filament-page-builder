@php
/**
 * Hero Centered Section Template
 * 
 * Available variables:
 * @var array $data - Section data (heading, subheading, cta_text, cta_url, background_color)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings (desktop, tablet, mobile)
 * @var string $customClasses - Custom CSS classes
 */
$heading = $data['heading'] ?? 'Welcome';
$subheading = $data['subheading'] ?? '';
$ctaText = $data['cta_text'] ?? '';
$ctaUrl = $data['cta_url'] ?? '#';
$bgColor = $data['background_color'] ?? '#1a1a2e';
@endphp

<section class="relative py-20 px-4 lg:py-32" style="background-color: {{ $bgColor }}">
    <div class="container mx-auto max-w-4xl text-center">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
            {{ $heading }}
        </h1>
        
        @if($subheading)
            <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                {{ $subheading }}
            </p>
        @endif
        
        @if($ctaText)
            <div class="mt-8">
                <a href="{{ $ctaUrl }}" 
                   class="inline-block px-8 py-4 bg-white text-gray-900 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                    {{ $ctaText }}
                </a>
            </div>
        @endif
    </div>
</section>
