{{-- Flowbite Default Hero Section --}}
@php
    $heading = $data['heading'] ?? 'We invest in the world\'s potential';
    $subheading = $data['subheading'] ?? '';
    $ctaPrimaryText = $data['cta_primary_text'] ?? 'Get started';
    $ctaPrimaryUrl = $data['cta_primary_url'] ?? '#';
    $ctaSecondaryText = $data['cta_secondary_text'] ?? '';
    $ctaSecondaryUrl = $data['cta_secondary_url'] ?? '#';
    $darkMode = $data['dark_mode'] ?? false;

    // Build background styles from section data
    $bgType = $section['background_type'] ?? '';
    $bgStyles = '';
    $bgClasses = $darkMode ? 'bg-gray-900' : 'bg-white'; // default classes
    $hasVideoBackground = false;
    $hasOverlay = $section['background_overlay'] ?? false;

    if ($bgType === 'color') {
        $bgStyles = 'background-color: ' . ($section['background_color'] ?? '#ffffff') . ';';
        $bgClasses = ''; // remove default bg classes
    } elseif ($bgType === 'gradient') {
        $bgStyles = 'background: ' . ($section['background_gradient'] ?? 'linear-gradient(to right, #3b82f6, #8b5cf6)') . ';';
        $bgClasses = ''; // remove default bg classes
    } elseif ($bgType === 'image') {
        $bgImage = $section['background_image'] ?? '';
        $size = $section['background_size'] ?? 'cover';
        $position = $section['background_position'] ?? 'center';
        $bgStyles = $bgImage ? "background-image: url('{$bgImage}'); background-size: {$size}; background-position: {$position}; background-repeat: no-repeat;" : '';
        $bgClasses = $bgImage ? '' : $bgClasses;
    } elseif ($bgType === 'video') {
        $hasVideoBackground = true;
        $bgStyles = 'position: relative; overflow: hidden;';
        $bgClasses = ''; // remove default bg classes
    }
@endphp

<section class="page-builder-section {{ $bgClasses }}" @if($bgStyles) style="{{ $bgStyles }}" @endif>
    {{-- Video Background --}}
    @if($hasVideoBackground && !empty($section['background_video']))
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: 0;">
            <video autoplay muted loop playsinline
                style="min-width: 100%; min-height: 100%; width: auto; height: auto; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); object-fit: cover;"
                @if(!empty($section['background_video_fallback'])) poster="{{ $section['background_video_fallback'] }}"
                @endif>
                <source src="{{ $section['background_video'] }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    @endif

    {{-- Overlay --}}
    @if($hasOverlay && in_array($bgType, ['image', 'video']))
        <div
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1;">
        </div>
    @endif

    {{-- Content --}}
    <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16" style="position: relative; z-index: 2;">
        <h1
            class="mb-4 text-4xl font-extrabold tracking-tight leading-none {{ $darkMode || $hasVideoBackground ? 'text-white' : 'text-gray-900' }} md:text-5xl lg:text-6xl">
            {{ $heading }}
        </h1>
        @if($subheading)
            <p
                class="mb-8 text-lg font-normal {{ $darkMode || $hasVideoBackground ? 'text-gray-300' : 'text-gray-500' }} lg:text-xl sm:px-16 lg:px-48">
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
                    class="sm:ms-4 inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center {{ $darkMode || $hasVideoBackground ? 'text-white border-white hover:bg-white/10' : 'text-gray-900 border-gray-300 hover:bg-gray-100' }} rounded-lg border focus:ring-4 focus:ring-gray-100">
                    {{ $ctaSecondaryText }}
                </a>
            @endif
        </div>
    </div>
</section>