@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'checked' => false,
    'required' => false,
    'error' => '',
    'helpText' => '',
    'description' => '',
])

@php
$inputId = $name . '_' . $value ?: 'radio_' . uniqid();
$isChecked = old($name) == $value || $checked;
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    <div class="flex items-start">
        <div class="flex items-center h-5">
            <input
                type="radio"
                id="{{ $inputId }}"
                name="{{ $name }}"
                value="{{ $value }}"
                {{ $isChecked ? 'checked' : '' }}
                {{ $required ? 'required' : '' }}
                class="h-4 w-4 text-gov-blue-600 focus:ring-gov-blue-500 border-gray-300 transition-colors duration-200"
            />
        </div>
        
        @if($label || $description)
            <div class="ml-3 text-sm">
                @if($label)
                    <label for="{{ $inputId }}" class="font-medium text-gov-blue-900 cursor-pointer">
                        {{ $label }}
                        @if($required)
                            <span class="text-red-500 ml-1">*</span>
                        @endif
                    </label>
                @endif
                
                @if($description)
                    <p class="text-gray-600">{{ $description }}</p>
                @endif
            </div>
        @endif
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
