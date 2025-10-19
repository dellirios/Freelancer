{{--
    Componente: Alert
    Descrição: Componente de alerta seguindo o Design System
    Autor: Sistema de Design
    Data: 2024
    
    Props:
    - type: 'info', 'success', 'warning', 'error' (padrão: 'info')
    - message: string (padrão: '')
    - title: string (padrão: '')
    - dismissible: boolean (padrão: false)
    - icon: boolean (padrão: true)
--}}

@props([
    'type' => 'info',
    'message' => '',
    'title' => '',
    'dismissible' => false,
    'icon' => true
])

@php
    $baseClasses = 'alert';
    
    $typeClasses = [
        'info' => 'alert--info',
        'success' => 'alert--success',
        'warning' => 'alert--warning',
        'error' => 'alert--error'
    ];
    
    $classes = $baseClasses . ' ' . ($typeClasses[$type] ?? $typeClasses['info']);
    
    if ($dismissible) {
        $classes .= ' alert--dismissible';
    }
    
    $iconPaths = [
        'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />',
        'error' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />'
    ];
    
    // Definir aria-live baseado no tipo de alerta
    $ariaLive = match($type) {
        'error' => 'assertive',
        'warning' => 'assertive',
        default => 'polite'
    };
    
    // Definir aria-describedby se houver título
    $ariaDescribedby = $title ? 'alert-title-' . uniqid() : null;
@endphp

<div 
    class="{{ $classes }}" 
    role="alert" 
    aria-live="{{ $ariaLive }}"
    @if($ariaDescribedby) aria-describedby="{{ $ariaDescribedby }}" @endif
    x-data="{ show: true }" 
    x-show="show" 
    x-transition
>
    <div class="alert__content">
        @if($icon)
            <div class="alert__icon">
                <svg class="alert__icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    {!! $iconPaths[$type] ?? $iconPaths['info'] !!}
                </svg>
            </div>
        @endif
        
        <div class="alert__text">
            @if ($title)
                <div class="alert__title" @if($ariaDescribedby) id="{{ $ariaDescribedby }}" @endif>{{ $title }}</div>
            @endif
            @if ($message)
                <div class="alert__message">{{ $message }}</div>
            @endif
            @if ($slot->isNotEmpty())
                <div class="alert__slot">{{ $slot }}</div>
            @endif
        </div>
        
        @if($dismissible)
            <button 
                type="button" 
                class="alert__dismiss" 
                @click="show = false"
                aria-label="Fechar alerta"
                tabindex="0"
                @keydown.enter="show = false"
                @keydown.space.prevent="show = false"
            >
                <svg class="alert__dismiss-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>
</div>