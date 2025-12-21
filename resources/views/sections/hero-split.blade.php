@php
/**
 * Hero Split Section Template
 * 
 * Available variables:
 * @var array $data - Section data (heading, description, image, cta_text, cta_url)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$heading = $data['heading'] ?? 'Grow Your Business';
$description = $data['description'] ?? '';
$image = is_array($data['image'] ?? null) ? ($data['image']['url'] ?? '') : ($data['image'] ?? '');
$ctaText = $data['cta_text'] ?? '';
$ctaUrl = $data['cta_url'] ?? '#';
@endphp

<section class="py-16 lg:py-24 px-4 bg-white">
    <div class="container mx-auto max-w-6xl">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            {{-- Content --}}
            <div class="order-2 lg:order-1">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    {{ $heading }}
                </h2>
                
                @if($description)
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        {{ $description }}
                    </p>
                @endif
                
                @if($ctaText)
                    <a href="{{ $ctaUrl }}" 
                       class="inline-block px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-colors">
                        {{ $ctaText }}
                    </a>
                @endif
            </div>
            
            {{-- Image --}}
            <div class="order-1 lg:order-2">
                @if($image)
                    <img src="{{ $image }}" 
                         alt="{{ $heading }}" 
                         class="w-full rounded-2xl shadow-2xl">
                @else
                    <div class="aspect-video bg-gray-200 rounded-2xl flex items-center justify-center">
                        <span class="text-gray-400">Image placeholder</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
