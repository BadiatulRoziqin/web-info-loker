@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'disabled' => false,
    'icon' => null,
    'iconPosition' => 'left',
])

@php
$baseClasses = 'inline-flex items-center justify-center font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

$variants = [
    'primary' => 'bg-gov-blue-600 hover:bg-gov-blue-700 text-white shadow-sm focus:ring-gov-blue-500',
    'secondary' => 'bg-gov-gold-600 hover:bg-gov-gold-700 text-white shadow-sm focus:ring-gov-gold-500',
    'outline' => 'border-2 border-gov-blue-600 text-gov-blue-600 hover:bg-gov-blue-600 hover:text-white focus:ring-gov-blue-500',
    'ghost' => 'text-gov-blue-600 hover:bg-gov-blue-50 focus:ring-gov-blue-500',
    'success' => 'bg-green-600 hover:bg-green-700 text-white shadow-sm focus:ring-green-500',
    'danger' => 'bg-red-600 hover:bg-red-700 text-white shadow-sm focus:ring-red-500',
    'warning' => 'bg-yellow-600 hover:bg-yellow-700 text-white shadow-sm focus:ring-yellow-500',
];

$sizes = [
    'xs' => 'px-2 py-1 text-xs rounded-md',
    'sm' => 'px-3 py-1.5 text-sm rounded-md',
    'md' => 'px-4 py-2 text-sm rounded-lg',
    'lg' => 'px-6 py-3 text-base rounded-lg',
    'xl' => 'px-8 py-4 text-lg rounded-xl',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon && $iconPosition === 'left')
            {!! $icon !!}
            @if($slot->isNotEmpty())
                <span class="ml-2">{{ $slot }}</span>
            @endif
        @elseif($icon && $iconPosition === 'right')
            @if($slot->isNotEmpty())
                <span class="mr-2">{{ $slot }}</span>
            @endif
            {!! $icon !!}
        @else
            {{ $slot }}
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon && $iconPosition === 'left')
            {!! $icon !!}
            @if($slot->isNotEmpty())
                <span class="ml-2">{{ $slot }}</span>
            @endif
        @elseif($icon && $iconPosition === 'right')
            @if($slot->isNotEmpty())
                <span class="mr-2">{{ $slot }}</span>
            @endif
            {!! $icon !!}
        @else
            {{ $slot }}
        @endif
    </button>
@endif
