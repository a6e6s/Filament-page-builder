{{-- Flowbite Visual Hero Section --}}
@php
    $heading = $data['heading'] ?? 'Payments tool for software companies';
    $subheading = $data['subheading'] ?? '';
    $image = $data['image'] ?? 'https://flowbite.s3.amazonaws.com/blocks/marketing-ui/hero/phone-mockup.png';
    $ctaText = $data['cta_text'] ?? 'Get started';
    $ctaUrl = $data['cta_url'] ?? '#';
    $features = $data['features'] ?? [];

    // Build background styles from section data
    $bgType = $section['background_type'] ?? '';
    $bgStyles = '';
    $bgClasses = 'bg-white dark:bg-gray-900'; // default classes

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
    }
@endphp

<section class="page-builder-section {{ $bgClasses }}" @if($bgStyles) style="{{ $bgStyles }}" @endif>
    <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
        <div class="mr-auto place-self-center lg:col-span-7">
            <h1
                class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl dark:text-white">
                {{ $heading }}
            </h1>
            @if($subheading)
                <p class="max-w-2xl mb-6 font-light text-gray-500 lg:mb-8 md:text-lg lg:text-xl dark:text-gray-400">
                    {{ $subheading }}
                </p>
            @endif

            @if(count($features) > 0)
                <ul class="mb-6 space-y-2">
                    @foreach($features as $feature)
                        <li class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-gray-600 dark:text-gray-400">{{ $feature['text'] ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($ctaText)
                <a href="{{ $ctaUrl }}"
                    class="inline-flex items-center justify-center px-5 py-3 mr-3 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                    {{ $ctaText }}
                    <svg class="w-5 h-5 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            @endif
        </div>
        <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
            @if($image)
                <img src="{{ $image }}" alt="hero image" class="w-full">
            @endif
        </div>
    </div>
</section>