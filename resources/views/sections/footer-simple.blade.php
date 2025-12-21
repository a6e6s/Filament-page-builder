@php
/**
 * Simple Footer Section Template
 * 
 * Available variables:
 * @var array $data - Section data (logo, description, copyright, links)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$logo = is_array($data['logo'] ?? null) ? ($data['logo']['url'] ?? '') : ($data['logo'] ?? '');
$description = $data['description'] ?? '';
$copyright = $data['copyright'] ?? '© ' . date('Y') . ' Your Company. All rights reserved.';
$links = $data['links'] ?? [];
@endphp

<footer class="py-12 px-4 bg-gray-900 text-gray-400">
    <div class="container mx-auto max-w-6xl">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            {{-- Logo & Description --}}
            <div class="lg:col-span-2">
                @if($logo)
                    <img src="{{ $logo }}" alt="Logo" class="h-8 mb-4">
                @endif
                
                @if($description)
                    <p class="text-gray-400 max-w-md">
                        {{ $description }}
                    </p>
                @endif
            </div>
            
            {{-- Links --}}
            @if(count($links) > 0)
                <div class="lg:col-span-2">
                    <h4 class="text-white font-semibold mb-4">Links</h4>
                    <ul class="space-y-2">
                        @foreach($links as $link)
                            @if(!empty($link['label']) && !empty($link['url']))
                                <li>
                                    <a href="{{ $link['url'] }}" class="text-gray-400 hover:text-white transition-colors">
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        
        {{-- Copyright --}}
        <div class="pt-8 border-t border-gray-800 text-center md:text-left">
            <p class="text-gray-500 text-sm">
                {{ $copyright }}
            </p>
        </div>
    </div>
</footer>
