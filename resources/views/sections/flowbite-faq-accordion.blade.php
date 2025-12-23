{{-- Flowbite FAQ Accordion Section --}}
@php
    $heading = $data['heading'] ?? 'Frequently asked questions';
    $subheading = $data['subheading'] ?? '';
    $questions = $data['questions'] ?? [];
@endphp

<section class="page-builder-section bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
        <h2 class="mb-8 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
            {{ $heading }}
        </h2>
        @if($subheading)
            <p class="mb-8 text-gray-500 dark:text-gray-400">{{ $subheading }}</p>
        @endif

        <div id="accordion-flush" data-accordion="collapse">
            @foreach($questions as $index => $question)
                <h2 id="accordion-heading-{{ $index }}">
                    <button type="button"
                        class="flex items-center justify-between w-full py-5 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400">
                        <span>{{ $question['question'] ?? '' }}</span>
                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5 5 1 1 5" />
                        </svg>
                    </button>
                </h2>
                <div id="accordion-body-{{ $index }}" class="py-5 border-b border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">{{ $question['answer'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>