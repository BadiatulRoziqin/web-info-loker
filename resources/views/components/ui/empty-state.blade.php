@props([
    'title' => 'Tidak ada data',
    'description' => '',
    'icon' => '',
    'actionText' => '',
    'actionUrl' => '',
    'actionButton' => '',
])

<div {{ $attributes->merge(['class' => 'text-center py-12']) }}>
    @if($icon)
        <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
            {!! $icon !!}
        </div>
    @else
        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2C16.89 4 16 4.89 16 6v7m4 0v5m0-5a4 4 0 108 0m-8 0a4 4 0 118 0m0 0v5m0-5a4 4 0 108 0m-8 0a4 4 0 118 0"/>
        </svg>
    @endif
    
    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $title }}</h3>
    
    @if($description)
        <p class="text-gray-600 mb-6 max-w-md mx-auto">{{ $description }}</p>
    @endif
    
    @if($actionButton)
        {!! $actionButton !!}
    @elseif($actionText && $actionUrl)
        <x-ui.button href="{{ $actionUrl }}" variant="primary">
            {{ $actionText }}
        </x-ui.button>
    @endif
</div>
