@props([
    'title' => '',
    'value' => '',
    'icon' => '',
    'iconColor' => 'gov-blue',
    'trend' => null,
    'trendValue' => null,
    'link' => null,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 hover:shadow-md hover:border-gov-blue-200 transition-all duration-200']) }}>
    <div class="flex items-center justify-between">
        <div class="flex items-center flex-1">
            @if($icon)
                <div class="p-3 rounded-full bg-gradient-to-r from-{{ $iconColor }}-100 to-{{ $iconColor }}-200 mr-4">
                    {!! $icon !!}
                </div>
            @endif
            
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-600">{{ $title }}</p>
                <p class="text-2xl font-bold text-gov-blue-900 mt-1">{{ $value }}</p>
                
                @if($trend && $trendValue)
                    <div class="flex items-center mt-2">
                        @if($trend === 'up')
                            <svg class="h-4 w-4 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17l9.2-9.2M17 17V7H7"/>
                            </svg>
                        @elseif($trend === 'down')
                            <svg class="h-4 w-4 text-red-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 7l-9.2 9.2M7 7v10h10"/>
                            </svg>
                        @endif
                        <span class="text-sm text-gray-500">{{ $trendValue }}</span>
                    </div>
                @endif
            </div>
        </div>
        
        @if($link)
            <a href="{{ $link }}" class="text-gov-blue-600 hover:text-gov-blue-800 transition-colors duration-200">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif
    </div>
</div>
