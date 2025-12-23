{{-- Flowbite Blog Cards Section --}}
@php
    $heading = $data['heading'] ?? 'Our blog';
    $subheading = $data['subheading'] ?? '';
    $posts = $data['posts'] ?? [];
    $columns = $data['columns'] ?? '3';
    $colClass = $columns === '2' ? 'lg:grid-cols-2' : 'lg:grid-cols-3';
@endphp

<section class="page-builder-section bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm text-center lg:mb-16 mb-8">
            <h2 class="mb-4 text-3xl lg:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                {{ $heading }}</h2>
            @if($subheading)
                <p class="font-light text-gray-500 sm:text-xl dark:text-gray-400">{{ $subheading }}</p>
            @endif
        </div>
        <div class="grid gap-8 {{ $colClass }}">
            @foreach($posts as $post)
                <article
                    class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                    @if(!empty($post['image']))
                        <img class="mb-5 rounded-lg w-full h-48 object-cover" src="{{ $post['image'] }}"
                            alt="{{ $post['title'] ?? '' }}">
                    @endif
                    <div class="flex justify-between items-center mb-5 text-gray-500">
                        @if(!empty($post['category']))
                            <span
                                class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-200">{{ $post['category'] }}</span>
                        @endif
                        @if(!empty($post['date']))
                            <span class="text-sm">{{ $post['date'] }}</span>
                        @endif
                    </div>
                    <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                        <a href="{{ $post['url'] ?? '#' }}">{{ $post['title'] ?? '' }}</a>
                    </h2>
                    <p class="mb-5 font-light text-gray-500 dark:text-gray-400">{{ $post['excerpt'] ?? '' }}</p>
                    <div class="flex justify-between items-center">
                        @if(!empty($post['author_name']))
                            <span class="text-sm text-gray-500">By {{ $post['author_name'] }}</span>
                        @endif
                        <a href="{{ $post['url'] ?? '#' }}"
                            class="inline-flex items-center font-medium text-blue-600 hover:underline">
                            Read more
                            <svg class="ml-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>