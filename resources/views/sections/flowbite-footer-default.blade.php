{{-- Flowbite Default Footer Section --}}
@php
    $logo = $data['logo'] ?? '';
    $logoText = $data['logo_text'] ?? 'Flowbite';
    $description = $data['description'] ?? '';
    $columns = $data['columns'] ?? [];
    $copyright = $data['copyright'] ?? '© 2024 Flowbite™. All Rights Reserved.';
    $socialFacebook = $data['social_facebook'] ?? '';
    $socialTwitter = $data['social_twitter'] ?? '';
    $socialGithub = $data['social_github'] ?? '';
    $socialLinkedin = $data['social_linkedin'] ?? '';
@endphp

<footer class="page-builder-section bg-white dark:bg-gray-900">
    <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
        <div class="md:flex md:justify-between">
            <div class="mb-6 md:mb-0">
                <a href="#" class="flex items-center">
                    @if($logo)
                        <img src="{{ $logo }}" class="h-8 me-3" alt="{{ $logoText }} Logo" />
                    @endif
                    <span
                        class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">{{ $logoText }}</span>
                </a>
                @if($description)
                    <p class="mt-4 max-w-md text-gray-500 dark:text-gray-400">{{ $description }}</p>
                @endif
            </div>
            @if(count($columns) > 0)
                <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-{{ min(count($columns), 4) }}">
                    @foreach($columns as $column)
                        @php
                            $links = collect(explode("\n", $column['links'] ?? ''))->map(function ($line) {
                                $parts = explode('|', trim($line));
                                return ['label' => $parts[0] ?? '', 'url' => $parts[1] ?? '#'];
                            })->filter(fn($l) => !empty($l['label']));
                        @endphp
                        <div>
                            <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">
                                {{ $column['title'] ?? '' }}</h2>
                            <ul class="text-gray-500 dark:text-gray-400 font-medium">
                                @foreach($links as $link)
                                    <li class="mb-4">
                                        <a href="{{ $link['url'] }}" class="hover:underline">{{ $link['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <hr class="my-6 border-gray-200 sm:mx-auto dark:border-gray-700 lg:my-8" />
        <div class="sm:flex sm:items-center sm:justify-between">
            <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">{{ $copyright }}</span>
            <div class="flex mt-4 sm:justify-center sm:mt-0">
                @if($socialFacebook)
                    <a href="{{ $socialFacebook }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 8 19">
                            <path fill-rule="evenodd"
                                d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif
                @if($socialTwitter)
                    <a href="{{ $socialTwitter }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white ms-5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 17">
                            <path fill-rule="evenodd"
                                d="M20 1.892a8.178 8.178 0 0 1-2.355.635 4.074 4.074 0 0 0 1.8-2.235 8.344 8.344 0 0 1-2.605.98A4.13 4.13 0 0 0 13.85 0a4.068 4.068 0 0 0-4.1 4.038 4 4 0 0 0 .105.919A11.705 11.705 0 0 1 1.4.734a4.006 4.006 0 0 0 1.268 5.392 4.165 4.165 0 0 1-1.859-.5v.05A4.057 4.057 0 0 0 4.1 9.635a4.19 4.19 0 0 1-1.856.07 4.108 4.108 0 0 0 3.831 2.807A8.36 8.36 0 0 1 0 14.184 11.732 11.732 0 0 0 6.291 16 11.502 11.502 0 0 0 17.964 4.5c0-.177 0-.35-.012-.523A8.143 8.143 0 0 0 20 1.892Z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif
                @if($socialGithub)
                    <a href="{{ $socialGithub }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white ms-5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 .333A9.911 9.911 0 0 0 6.866 19.65c.5.092.678-.215.678-.477 0-.237-.01-1.017-.014-1.845-2.757.6-3.338-1.169-3.338-1.169a2.627 2.627 0 0 0-1.1-1.451c-.9-.615.07-.6.07-.6a2.084 2.084 0 0 1 1.518 1.021 2.11 2.11 0 0 0 2.884.823c.044-.503.268-.973.63-1.325-2.2-.25-4.516-1.1-4.516-4.9A3.832 3.832 0 0 1 4.7 7.068a3.56 3.56 0 0 1 .095-2.623s.832-.266 2.726 1.016a9.409 9.409 0 0 1 4.962 0c1.89-1.282 2.717-1.016 2.717-1.016.366.83.402 1.768.1 2.623a3.827 3.827 0 0 1 1.02 2.659c0 3.807-2.319 4.644-4.525 4.889a2.366 2.366 0 0 1 .673 1.834c0 1.326-.012 2.394-.012 2.72 0 .263.18.572.681.475A9.911 9.911 0 0 0 10 .333Z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif
                @if($socialLinkedin)
                    <a href="{{ $socialLinkedin }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white ms-5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>