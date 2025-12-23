{{-- Flowbite Testimonial Cards Section --}}
@php
    $heading = $data['heading'] ?? 'Testimonials';
    $testimonials = $data['testimonials'] ?? [];
@endphp

<section class="page-builder-section bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                {{ $heading }}
            </h2>
        </div>
        <div class="grid mb-8 lg:mb-12 lg:grid-cols-2 gap-8">
            @foreach($testimonials as $testimonial)
                <figure
                    class="flex flex-col justify-center items-center p-8 text-center bg-gray-50 border-b border-gray-200 md:p-12 lg:border-r dark:bg-gray-800 dark:border-gray-700 rounded-lg">
                    @if(!empty($testimonial['rating']))
                        <div class="flex mb-4">
                            @for($i = 0; $i < (int) ($testimonial['rating'] ?? 5); $i++)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                    @endif
                    <blockquote class="mx-auto mb-4 max-w-2xl text-gray-500 lg:mb-8 dark:text-gray-400">
                        <p class="my-4">"{{ $testimonial['quote'] ?? '' }}"</p>
                    </blockquote>
                    <figcaption class="flex justify-center items-center space-x-3">
                        @if(!empty($testimonial['author_avatar']))
                            <img class="w-9 h-9 rounded-full" src="{{ $testimonial['author_avatar'] }}"
                                alt="{{ $testimonial['author_name'] ?? '' }}">
                        @endif
                        <div class="space-y-0.5 font-medium dark:text-white text-left">
                            <div>{{ $testimonial['author_name'] ?? '' }}</div>
                            <div class="text-sm font-light text-gray-500 dark:text-gray-400">
                                {{ $testimonial['author_role'] ?? '' }}
                                @if(!empty($testimonial['author_company']))
                                    at {{ $testimonial['author_company'] }}
                                @endif
                            </div>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>