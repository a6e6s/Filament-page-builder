@php
/**
 * Features Grid Section Template
 * 
 * Available variables:
 * @var array $data - Section data (title, subtitle, columns, features)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$title = $data['title'] ?? 'Our Features';
$subtitle = $data['subtitle'] ?? '';
$columns = $data['columns'] ?? '3';
$features = $data['features'] ?? [];

$gridCols = match($columns) {
    '2' => 'md:grid-cols-2',
    '4' => 'md:grid-cols-2 lg:grid-cols-4',
    default => 'md:grid-cols-2 lg:grid-cols-3',
};
@endphp

<section class="py-16 lg:py-24 px-4 bg-gray-50">
    <div class="container mx-auto max-w-6xl">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                {{ $title }}
            </h2>
            @if($subtitle)
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        {{-- Features Grid --}}
        @if(count($features) > 0)
            <div class="grid {{ $gridCols }} gap-8">
                @foreach($features as $feature)
                    <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                        @if(!empty($feature['icon']))
                            <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center mb-4">
                                <span class="text-2xl">{{ $feature['icon'] }}</span>
                            </div>
                        @endif
                        
                        @if(!empty($feature['title']))
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                {{ $feature['title'] }}
                            </h3>
                        @endif
                        
                        @if(!empty($feature['description']))
                            <p class="text-gray-600">
                                {{ $feature['description'] }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-400 py-12">
                <p>No features added yet.</p>
            </div>
        @endif
    </div>
</section>
