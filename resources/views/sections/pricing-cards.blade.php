@php
/**
 * Pricing Cards Section Template
 * 
 * Available variables:
 * @var array $data - Section data (title, subtitle, plans)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$title = $data['title'] ?? 'Pricing Plans';
$subtitle = $data['subtitle'] ?? '';
$plans = $data['plans'] ?? [];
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

        {{-- Pricing Cards --}}
        @if(count($plans) > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-{{ min(count($plans), 3) }} gap-8">
                @foreach($plans as $plan)
                    @php
                        $highlighted = $plan['highlighted'] ?? false;
                        $features = $plan['features'] ?? '';
                        $featureList = is_string($features) ? array_filter(explode("\n", $features)) : (array)$features;
                    @endphp
                    
                    <div class="relative bg-white rounded-2xl shadow-lg p-8 {{ $highlighted ? 'ring-2 ring-primary-500' : '' }}">
                        @if($highlighted)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-primary-500 text-white text-sm font-semibold px-4 py-1 rounded-full">
                                    Most Popular
                                </span>
                            </div>
                        @endif
                        
                        @if(!empty($plan['name']))
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">
                                {{ $plan['name'] }}
                            </h3>
                        @endif
                        
                        <div class="mb-6">
                            <span class="text-4xl font-bold text-gray-900">{{ $plan['price'] ?? '$0' }}</span>
                            <span class="text-gray-500">{{ $plan['period'] ?? '/month' }}</span>
                        </div>
                        
                        @if(count($featureList) > 0)
                            <ul class="space-y-3 mb-8">
                                @foreach($featureList as $feature)
                                    <li class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ trim($feature) }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        
                        @if(!empty($plan['cta_text']))
                            <a href="#" 
                               class="block w-full text-center px-6 py-3 {{ $highlighted ? 'bg-primary-600 text-white hover:bg-primary-700' : 'bg-gray-100 text-gray-900 hover:bg-gray-200' }} font-semibold rounded-lg transition-colors">
                                {{ $plan['cta_text'] }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-400 py-12">
                <p>No pricing plans added yet.</p>
            </div>
        @endif
    </div>
</section>
