@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'value' => '',
    'error' => '',
    'helpText' => '',
    'icon' => null,
])

@php
$inputId = $name ?: 'input_' . uniqid();
$inputClasses = 'block w-full px-4 py-3 text-gov-blue-900 bg-white border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gov-blue-500 focus:border-gov-blue-500 transition-all duration-200';

if($error) {
    $inputClasses .= ' border-red-300 focus:ring-red-500 focus:border-red-500';
}

if($icon) {
    $inputClasses .= ' pl-12';
}
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-gov-blue-900">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        @if($icon)
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <div class="h-5 w-5 text-gray-400">
                    {!! $icon !!}
                </div>
            </div>
        @endif
        
        <input
            type="{{ $type }}"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            class="{{ $inputClasses }}"
        />
    </div>
    
    @if($error)
        <p class="text-sm text-red-600 flex items-center">
            <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ $error }}
        </p>
    @endif
    
    @if($helpText && !$error)
        <p class="text-sm text-gray-600">{{ $helpText }}</p>
    @endif
</div>
