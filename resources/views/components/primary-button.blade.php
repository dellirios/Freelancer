{{--
    Componente: Primary Button
    Descrição: Botão primário seguindo o Design System
    Autor: Sistema de Design
    Data: 2024
    
    Props:
    - size: 'sm', 'md', 'lg' (padrão: 'md')
    - variant: 'solid', 'outline', 'ghost' (padrão: 'solid')
    - loading: boolean (padrão: false)
    - disabled: boolean (padrão: false)
--}}

@props([
    'size' => 'md',
    'variant' => 'solid',
    'loading' => false,
    'disabled' => false,
    'type' => 'button'
])

@php
    $baseClasses = 'btn btn--primary';
    
    $sizeClasses = [
        'sm' => 'btn--sm',
        'md' => 'btn--md',
        'lg' => 'btn--lg'
    ];
    
    $variantClasses = [
        'solid' => 'btn--solid',
        'outline' => 'btn--outline',
        'ghost' => 'btn--ghost'
    ];
    
    $classes = $baseClasses . ' ' . 
               ($sizeClasses[$size] ?? $sizeClasses['md']) . ' ' .
               ($variantClasses[$variant] ?? $variantClasses['solid']);
    
    if ($loading) {
        $classes .= ' btn--loading';
    }
    
    if ($disabled) {
        $classes .= ' btn--disabled';
    }
@endphp

<button 
    {{ $attributes->merge([
        'type' => $type,
        'class' => $classes,
        'disabled' => $disabled || $loading
    ]) }}
>
    @if($loading)
        <span class="btn__spinner" aria-hidden="true"></span>
    @endif
    <span class="{{ $loading ? 'btn__text--loading' : '' }}">
        {{ $slot }}
    </span>
</button>
