@php
/**
 * Text Block Section Template
 * 
 * Available variables:
 * @var array $data - Section data (content, max_width)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$content = $data['content'] ?? '';
$maxWidth = $data['max_width'] ?? 'lg';

$widthClass = match($maxWidth) {
    'full' => 'max-w-full',
    'xl' => 'max-w-5xl',
    'md' => 'max-w-2xl',
    default => 'max-w-4xl',
};
@endphp

<section class="py-12 lg:py-16 px-4 bg-white">
    <div class="container mx-auto {{ $widthClass }}">
        <div class="prose prose-lg max-w-none">
            {!! $content !!}
        </div>
    </div>
</section>
