@php
/**
 * Team Grid Section Template
 * 
 * Available variables:
 * @var array $data - Section data (title, subtitle, columns, members)
 * @var array $section - Full section data
 * @var array $visibility - Visibility settings
 * @var string $customClasses - Custom CSS classes
 */
$title = $data['title'] ?? 'Meet Our Team';
$subtitle = $data['subtitle'] ?? '';
$columns = $data['columns'] ?? '3';
$members = $data['members'] ?? [];

$gridCols = match($columns) {
    '2' => 'md:grid-cols-2',
    '4' => 'md:grid-cols-2 lg:grid-cols-4',
    default => 'md:grid-cols-2 lg:grid-cols-3',
};
@endphp

<section class="py-16 lg:py-24 px-4 bg-white">
    <div class="container mx-auto max-w-6xl">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                {{ $title }}
            </h2>
            @if($subtitle)
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        {{-- Team Grid --}}
        @if(count($members) > 0)
            <div class="grid {{ $gridCols }} gap-8">
                @foreach($members as $member)
                    <div class="text-center">
                        @php
                            $photo = is_array($member['photo'] ?? null) ? ($member['photo']['url'] ?? '') : ($member['photo'] ?? '');
                        @endphp
                        
                        @if($photo)
                            <img src="{{ $photo }}" 
                                 alt="{{ $member['name'] ?? 'Team member' }}" 
                                 class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                        @else
                            <div class="w-32 h-32 rounded-full mx-auto mb-4 bg-gray-200 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        @endif
                        
                        @if(!empty($member['name']))
                            <h3 class="text-xl font-semibold text-gray-900 mb-1">
                                {{ $member['name'] }}
                            </h3>
                        @endif
                        
                        @if(!empty($member['role']))
                            <p class="text-primary-600 font-medium mb-2">
                                {{ $member['role'] }}
                            </p>
                        @endif
                        
                        @if(!empty($member['bio']))
                            <p class="text-gray-600 text-sm">
                                {{ $member['bio'] }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-400 py-12">
                <p>No team members added yet.</p>
            </div>
        @endif
    </div>
</section>
