{{--
    Componente: Badge
    Descrição: Componente de badge/etiqueta seguindo o Design System
    Autor: Sistema de Design
    Data: 2024
    
    Props:
    - variant: 'primary', 'secondary', 'success', 'warning', 'error', 'info' (padrão: 'primary')
    - size: 'sm', 'md', 'lg' (padrão: 'md')
    - style: 'solid', 'outline', 'soft' (padrão: 'solid')
    - icon: string (padrão: '')
    - removable: boolean (padrão: false)
--}}

@props([
    'variant' => 'primary',
    'size' => 'md',
    'style' => 'solid',
    'icon' => '',
    'removable' => false
])

@php
    $baseClasses = 'badge';
    
    $variantClasses = [
        'primary' => 'badge--primary',
        'secondary' => 'badge--secondary',
        'success' => 'badge--success',
        'warning' => 'badge--warning',
        'error' => 'badge--error',
        'info' => 'badge--info'
    ];
    
    $sizeClasses = [
        'sm' => 'badge--sm',
        'md' => 'badge--md',
        'lg' => 'badge--lg'
    ];
    
    $styleClasses = [
        'solid' => 'badge--solid',
        'outline' => 'badge--outline',
        'soft' => 'badge--soft'
    ];
    
    $classes = $baseClasses . ' ' . 
               ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' .
               ($sizeClasses[$size] ?? $sizeClasses['md']) . ' ' .
               ($styleClasses[$style] ?? $styleClasses['solid']);
    
    if ($removable) {
        $classes .= ' badge--removable';
    }
    
    $iconSvgs = [
        'check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />',
        'x' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />',
        'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />',
        'star' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />'
    ];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }} x-data="{ show: true }" x-show="show">
    <span class="badge__content">
        @if($icon && isset($iconSvgs[$icon]))
            <svg class="badge__icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                {!! $iconSvgs[$icon] !!}
            </svg>
        @endif
        
        <span class="badge__text">{{ $slot }}</span>
        
        @if($removable)
            <button 
                type="button" 
                class="badge__remove" 
                @click="show = false"
                aria-label="Remover badge"
            >
                <svg class="badge__remove-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </span>
</span>