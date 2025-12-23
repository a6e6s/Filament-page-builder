{{-- Flowbite Content Stats Section --}}
@php
    $heading = $data['heading'] ?? 'Trusted by teams worldwide';
    $subheading = $data['subheading'] ?? '';
    $stats = $data['stats'] ?? [];
    $darkMode = $data['dark_mode'] ?? true;
@endphp

<section class="page-builder-section {{ $darkMode ? 'bg-gray-900' : 'bg-white' }}">
    <div class="max-w-screen-xl px-4 py-8 mx-auto text-center lg:py-16 lg:px-6">
        <dl
            class="grid max-w-screen-md gap-8 mx-auto {{ $darkMode ? 'text-white' : 'text-gray-900' }} sm:grid-cols-{{ min(count($stats), 3) }}">
            @foreach($stats as $stat)
                <div class="flex flex-col items-center justify-center">
                    <dt class="mb-2 text-3xl md:text-4xl font-extrabold">{{ $stat['number'] ?? '0' }}</dt>
                    <dd class="font-light {{ $darkMode ? 'text-gray-400' : 'text-gray-500' }}">{{ $stat['label'] ?? '' }}
                    </dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>