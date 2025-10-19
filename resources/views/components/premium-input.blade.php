@props([
    'type' => 'text',
    'label' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
    'icon' => null,
    'iconPosition' => 'left', // left, right
    'size' => 'md' // sm, md, lg
])

@php
    $inputId = $attributes->get('id', 'input_' . uniqid());
    
    $baseClasses = 'block w-full rounded-xl border-0 bg-white shadow-soft transition-all duration-300 focus:ring-2 focus:ring-offset-2 placeholder:text-neutral-400 font-inter';
    
    $sizeClasses = [
        'sm' => 'px-3 py-2 text-sm',
        'md' => 'px-4 py-3 text-sm',
        'lg' => 'px-5 py-4 text-base'
    ];
    
    $iconPadding = [
        'sm' => $iconPosition === 'left' ? 'pl-10' : 'pr-10',
        'md' => $iconPosition === 'left' ? 'pl-11' : 'pr-11',
        'lg' => $iconPosition === 'left' ? 'pl-12' : 'pr-12'
    ];
    
    $stateClasses = $error 
        ? 'ring-2 ring-red-500 border-red-500 focus:ring-red-500 focus:border-red-500'
        : 'ring-1 ring-neutral-200 border-neutral-200 focus:ring-primary-500 focus:border-primary-500 hover:ring-neutral-300';
    
    $disabledClasses = $disabled ? 'bg-neutral-50 text-neutral-500 cursor-not-allowed' : 'bg-white text-neutral-900';
    
    // Validação para evitar erros de offset
    $size = isset($sizeClasses[$size]) ? $size : 'md';
    
    $iconClasses = $icon ? $iconPadding[$size] : '';
    
    $classes = $baseClasses . ' ' . $sizeClasses[$size] . ' ' . $stateClasses . ' ' . $disabledClasses . ' ' . $iconClasses;
@endphp

<div class="space-y-2">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-neutral-700 font-inter">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        @if($icon)
            <div class="absolute inset-y-0 {{ $iconPosition === 'left' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                <svg class="w-5 h-5 {{ $error ? 'text-red-400' : 'text-neutral-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $icon !!}
                </svg>
            </div>
        @endif
        
        @if($type === 'textarea')
            <textarea
                id="{{ $inputId }}"
                {{ $attributes->merge(['class' => $classes]) }}
                @if($placeholder) placeholder="{{ $placeholder }}" @endif
                @if($required) required @endif
                @if($disabled) disabled @endif
                rows="4"
            >{{ $slot }}</textarea>
        @elseif($type === 'select')
            <select
                id="{{ $inputId }}"
                {{ $attributes->merge(['class' => $classes]) }}
                @if($required) required @endif
                @if($disabled) disabled @endif
            >
                {{ $slot }}
            </select>
        @else
            <input
                type="{{ $type }}"
                id="{{ $inputId }}"
                {{ $attributes->merge(['class' => $classes]) }}
                @if($placeholder) placeholder="{{ $placeholder }}" @endif
                @if($required) required @endif
                @if($disabled) disabled @endif
            />
        @endif
    </div>
    
    @if($error)
        <p class="text-sm text-red-600 font-medium font-inter flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ $error }}
        </p>
    @elseif($helper)
        <p class="text-sm text-neutral-500 font-inter">{{ $helper }}</p>
    @endif
</div>