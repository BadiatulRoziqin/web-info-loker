@props([
    'title' => '',
    'subtitle' => '',
    'icon' => '',
    'iconColor' => 'gov-blue',
    'headerActions' => '',
    'noPadding' => false,
    'hover' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm border border-gov-blue-100' . ($hover ? ' hover:shadow-md transition-all duration-200' : '')]) }}>
    @if($title || $headerActions || $icon)
        <div class="px-6 py-5 border-b border-gov-blue-100">
            <div class="flex items-center justify-between">
                @if($title || $icon)
                    <div class="flex items-center">
                        @if($icon)
                            <div class="p-2 bg-gradient-to-r from-{{ $iconColor }}-100 to-{{ $iconColor }}-200 rounded-lg mr-3">
                                {!! $icon !!}
                            </div>
                        @endif
                        <div>
                            @if($title)
                                <h3 class="text-lg font-semibold text-gov-blue-900">{{ $title }}</h3>
                            @endif
                            @if($subtitle)
                                <p class="text-sm text-gray-600 mt-1">{{ $subtitle }}</p>
                            @endif
                        </div>
                    </div>
                @endif
                
                @if($headerActions)
                    <div class="flex items-center space-x-3">
                        {!! $headerActions !!}
                    </div>
                @endif
            </div>
        </div>
    @endif
    
    <div class="{{ $noPadding ? '' : 'p-6' }}">
        {{ $slot }}
    </div>
</div>
