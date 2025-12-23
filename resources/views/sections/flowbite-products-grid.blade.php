{{-- Flowbite Products Grid Section --}}
@php
    $heading = $data['heading'] ?? 'Our Products';
    $products = $data['products'] ?? [];
    $columns = $data['columns'] ?? '4';
    $colClass = match ($columns) {
        '2' => 'sm:grid-cols-2',
        '3' => 'sm:grid-cols-2 lg:grid-cols-3',
        default => 'sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4',
    };
@endphp

<section class="page-builder-section bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <h2 class="mb-8 text-3xl font-extrabold text-gray-900 dark:text-white">{{ $heading }}</h2>
        <div class="grid gap-4 {{ $colClass }}">
            @foreach($products as $product)
                <div class="w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
                    <a href="{{ $product['url'] ?? '#' }}">
                        @if(!empty($product['image']))
                            <img class="p-4 rounded-t-lg w-full h-48 object-cover" src="{{ $product['image'] }}"
                                alt="{{ $product['name'] ?? '' }}" />
                        @endif
                    </a>
                    @if(!empty($product['badge']))
                        <span
                            class="ml-4 bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-blue-200">{{ $product['badge'] }}</span>
                    @endif
                    <div class="px-5 pb-5">
                        <a href="{{ $product['url'] ?? '#' }}">
                            <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                                {{ $product['name'] ?? '' }}</h5>
                        </a>
                        @if(!empty($product['description']))
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $product['description'] }}</p>
                        @endif
                        @if(!empty($product['rating']))
                            <div class="flex items-center mt-2.5 mb-5">
                                @for($i = 0; $i < (int) $product['rating']; $i++)
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 22 20">
                                        <path
                                            d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                @endfor
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <span
                                class="text-2xl font-bold text-gray-900 dark:text-white">{{ $product['price'] ?? '' }}</span>
                            @if(!empty($product['original_price']))
                                <span class="text-sm text-gray-500 line-through">{{ $product['original_price'] }}</span>
                            @endif
                        </div>
                        <a href="{{ $product['url'] ?? '#' }}"
                            class="mt-4 block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Add
                            to cart</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>