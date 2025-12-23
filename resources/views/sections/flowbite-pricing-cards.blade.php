{{-- Flowbite Pricing Cards Section --}}
@php
    $heading = $data['heading'] ?? 'Designed for business teams like yours';
    $subheading = $data['subheading'] ?? '';
    $plans = $data['plans'] ?? [];
@endphp

<section class="page-builder-section bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                {{ $heading }}
            </h2>
            @if($subheading)
                <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">
                    {{ $subheading }}
                </p>
            @endif
        </div>
        <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
            @foreach($plans as $plan)
                @php
                    $features = array_filter(explode("\n", $plan['features'] ?? ''));
                    $isHighlighted = $plan['highlighted'] ?? false;
                @endphp
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border {{ $isHighlighted ? 'border-blue-600 shadow-lg scale-105' : 'border-gray-100 shadow' }} dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-semibold">{{ $plan['name'] ?? '' }}</h3>
                    @if(!empty($plan['description']))
                        <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ $plan['description'] }}</p>
                    @endif
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">{{ $plan['price'] ?? '' }}</span>
                        <span class="text-gray-500 dark:text-gray-400">{{ $plan['period'] ?? '/month' }}</span>
                    </div>
                    <ul role="list" class="mb-8 space-y-4 text-left">
                        @foreach($features as $feature)
                            <li class="flex items-center space-x-3">
                                <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>{{ trim($feature) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="#"
                        class="text-white {{ $isHighlighted ? 'bg-blue-600 hover:bg-blue-700' : 'bg-blue-600 hover:bg-blue-700' }} focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-blue-900">
                        {{ $plan['cta_text'] ?? 'Get started' }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>