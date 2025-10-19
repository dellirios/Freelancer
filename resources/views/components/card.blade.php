{{--
    Componente: Card
    Descrição: Exibe um contêiner de conteúdo estilizado seguindo o Design System
    Autor: Sistema de Design
    Data: 2024
    
    Props:
    - variant: 'default', 'elevated', 'outlined' (padrão: 'default')
    - size: 'sm', 'md', 'lg' (padrão: 'md')
    - interactive: boolean (padrão: false)
--}}

@props([
    'variant' => 'default',
    'size' => 'md',
    'interactive' => false
])

@php
    $baseClasses = 'card';
    
    $variantClasses = [
        'default' => 'card--default',
        'elevated' => 'card--elevated',
        'outlined' => 'card--outlined'
    ];
    
    $sizeClasses = [
        'sm' => 'card--sm',
        'md' => 'card--md',
        'lg' => 'card--lg'
    ];
    
    $classes = $baseClasses . ' ' . 
               ($variantClasses[$variant] ?? $variantClasses['default']) . ' ' .
               ($sizeClasses[$size] ?? $sizeClasses['md']);
    
    if ($interactive) {
        $classes .= ' card--interactive';
    }
    
    // Atributos de acessibilidade para cards interativos
    $accessibilityAttrs = [];
    if ($interactive) {
        $accessibilityAttrs['role'] = 'button';
        $accessibilityAttrs['tabindex'] = '0';
        $accessibilityAttrs['aria-label'] = $attributes->get('aria-label', 'Card interativo');
    }
@endphp

<div {{ $attributes->merge(array_merge(['class' => $classes], $accessibilityAttrs)) }}>
    {{ $slot }}
</div>