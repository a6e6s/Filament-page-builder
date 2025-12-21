@php
/**
 * Image + Text Section Template
 * 
 * Available variables:
 * @var array $data - Section data (image, image_position, title, content)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$image = is_array($data['image'] ?? null) ? ($data['image']['url'] ?? '') : ($data['image'] ?? '');
$position = $data['image_position'] ?? 'left';
$title = $data['title'] ?? '';
$content = $data['content'] ?? '';
@endphp

<section class="py-16 lg:py-24 px-4 bg-white">
    <div class="container mx-auto max-w-6xl">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            {{-- Image --}}
            <div class="{{ $position === 'right' ? 'lg:order-2' : '' }}">
                @if($image)
                    <img src="{{ $image }}" 
                         alt="{{ $title }}" 
                         class="w-full rounded-2xl shadow-lg">
                @else
                    <div class="aspect-video bg-gray-200 rounded-2xl flex items-center justify-center">
                        <span class="text-gray-400">Image placeholder</span>
                    </div>
                @endif
            </div>
            
            {{-- Content --}}
            <div class="{{ $position === 'right' ? 'lg:order-1' : '' }}">
                @if($title)
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        {{ $title }}
                    </h2>
                @endif
                
                @if($content)
                    <div class="prose prose-lg max-w-none text-gray-600">
                        {!! $content !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
