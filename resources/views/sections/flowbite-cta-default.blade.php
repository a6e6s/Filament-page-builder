{{-- Flowbite Default CTA Section --}}
@php
    $heading = $data['heading'] ?? 'Start your free trial today';
    $subheading = $data['subheading'] ?? '';
    $ctaPrimaryText = $data['cta_primary_text'] ?? 'Free trial for 30 days';
    $ctaPrimaryUrl = $data['cta_primary_url'] ?? '#';
    $ctaSecondaryText = $data['cta_secondary_text'] ?? '';
    $ctaSecondaryUrl = $data['cta_secondary_url'] ?? '#';
    $darkMode = $data['dark_mode'] ?? true;
@endphp

<section class="page-builder-section {{ $darkMode ? 'bg-gray-900' : 'bg-white' }}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm text-center">
            <h2
                class="mb-4 text-4xl tracking-tight font-extrabold leading-tight {{ $darkMode ? 'text-white' : 'text-gray-900' }}">
                {{ $heading }}
            </h2>
            @if($subheading)
                <p class="mb-6 font-light {{ $darkMode ? 'text-gray-400' : 'text-gray-500' }} md:text-lg">
                    {{ $subheading }}
                </p>
            @endif
            <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0 sm:space-x-4">
                @if($ctaPrimaryText)
                    <a href="{{ $ctaPrimaryUrl }}"
                        class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                        {{ $ctaPrimaryText }}
                        <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M1 5h12m0 0L9 1m4 4L9 9" />
                        </svg>
                    </a>
                @endif
                @if($ctaSecondaryText)
                    <a href="{{ $ctaSecondaryUrl }}"
                        class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center {{ $darkMode ? 'text-white border-gray-700 hover:bg-gray-700' : 'text-gray-900 border-gray-300 hover:bg-gray-100' }} rounded-lg border focus:ring-4 focus:ring-gray-100">
                        {{ $ctaSecondaryText }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>