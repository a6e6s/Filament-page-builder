@php
/**
 * Testimonials Carousel Section Template
 * 
 * Available variables:
 * @var array $data - Section data (title, testimonials)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$title = $data['title'] ?? 'What Our Clients Say';
$testimonials = $data['testimonials'] ?? [];
@endphp

<section class="py-16 lg:py-24 px-4 bg-white">
    <div class="container mx-auto max-w-6xl">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                {{ $title }}
            </h2>
        </div>

        {{-- Testimonials --}}
        @if(count($testimonials) > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($testimonials as $testimonial)
                    <div class="bg-gray-50 rounded-2xl p-8">
                        {{-- Quote --}}
                        @if(!empty($testimonial['quote']))
                            <blockquote class="text-gray-700 mb-6 italic">
                                "{{ $testimonial['quote'] }}"
                            </blockquote>
                        @endif
                        
                        {{-- Author --}}
                        <div class="flex items-center">
                            @php
                                $avatar = is_array($testimonial['avatar'] ?? null) ? ($testimonial['avatar']['url'] ?? '') : ($testimonial['avatar'] ?? '');
                            @endphp
                            
                            @if($avatar)
                                <img src="{{ $avatar }}" 
                                     alt="{{ $testimonial['author'] ?? 'Customer' }}" 
                                     class="w-12 h-12 rounded-full mr-4 object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full mr-4 bg-primary-100 flex items-center justify-center">
                                    <span class="text-primary-600 font-semibold text-lg">
                                        {{ strtoupper(substr($testimonial['author'] ?? 'C', 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                            
                            <div>
                                @if(!empty($testimonial['author']))
                                    <p class="font-semibold text-gray-900">
                                        {{ $testimonial['author'] }}
                                    </p>
                                @endif
                                
                                @if(!empty($testimonial['role']))
                                    <p class="text-sm text-gray-500">
                                        {{ $testimonial['role'] }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-400 py-12">
                <p>No testimonials added yet.</p>
            </div>
        @endif
    </div>
</section>
