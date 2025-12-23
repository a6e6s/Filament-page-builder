{{-- Flowbite Default Hero Section --}}
@php
    $heading = $data['heading'] ?? 'We invest in the world\'s potential';
    $subheading = $data['subheading'] ?? '';
    $ctaPrimaryText = $data['cta_primary_text'] ?? 'Get started';
    $ctaPrimaryUrl = $data['cta_primary_url'] ?? '#';
    $ctaSecondaryText = $data['cta_secondary_text'] ?? '';
    $ctaSecondaryUrl = $data['cta_secondary_url'] ?? '#';
    $darkMode = $data['dark_mode'] ?? false;
@endphp

<section class="page-builder-section {{ $darkMode ? 'bg-gray-900' : 'bg-white' }}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16">
        <h1
            class="mb-4 text-4xl font-extrabold tracking-tight leading-none {{ $darkMode ? 'text-white' : 'text-gray-900' }} md:text-5xl lg:text-6xl">
            {{ $heading }}
        </h1>
        @if($subheading)
            <p
                class="mb-8 text-lg font-normal {{ $darkMode ? 'text-gray-400' : 'text-gray-500' }} lg:text-xl sm:px-16 lg:px-48">
                {{ $subheading }}
            </p>
        @endif
        <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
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
                    class="sm:ms-4 inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center {{ $darkMode ? 'text-white' : 'text-gray-900' }} rounded-lg border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 {{ $darkMode ? 'dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800' : '' }}">
                    {{ $ctaSecondaryText }}
                </a>
            @endif
        </div>
    </div>
</section>