{{-- Flowbite Newsletter CTA Section --}}
@php
    $heading = $data['heading'] ?? 'Sign up for our newsletter';
    $subheading = $data['subheading'] ?? '';
    $buttonText = $data['button_text'] ?? 'Subscribe';
    $placeholder = $data['placeholder'] ?? 'Enter your email';
    $privacyText = $data['privacy_text'] ?? '';
    $privacyLinkText = $data['privacy_link_text'] ?? '';
    $privacyLinkUrl = $data['privacy_link_url'] ?? '#';
@endphp

<section class="page-builder-section bg-white dark:bg-gray-900">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-md sm:text-center">
            <h2 class="mb-4 text-3xl tracking-tight font-extrabold text-gray-900 sm:text-4xl dark:text-white">
                {{ $heading }}
            </h2>
            @if($subheading)
                <p class="mx-auto mb-8 max-w-2xl font-light text-gray-500 md:mb-12 sm:text-xl dark:text-gray-400">
                    {{ $subheading }}
                </p>
            @endif
            <form action="#" class="mx-auto max-w-screen-sm">
                <div class="flex items-center mb-3">
                    <div class="relative mr-3 w-full">
                        <label for="newsletter-email"
                            class="hidden mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Email</label>
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                        <input
                            class="block p-3 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="{{ $placeholder }}" type="email" id="newsletter-email" required>
                    </div>
                    <button type="submit"
                        class="py-3 px-5 text-sm font-medium text-center text-white rounded-lg cursor-pointer bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ $buttonText }}
                    </button>
                </div>
                @if($privacyText)
                    <div class="text-sm font-medium text-left text-gray-500 dark:text-gray-300">
                        {{ $privacyText }}
                        @if($privacyLinkText)
                            <a href="{{ $privacyLinkUrl }}"
                                class="text-blue-600 hover:underline dark:text-blue-500">{{ $privacyLinkText }}</a>
                        @endif
                    </div>
                @endif
            </form>
        </div>
    </div>
</section>