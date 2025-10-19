@props([
    'variant' => 'default', // default, gradient, metric, alert
    'padding' => 'default', // sm, default, lg
    'hover' => true,
    'shadow' => 'soft', // soft, premium, none
    'icon' => null,
    'iconColor' => 'primary',
    'title' => null,
    'subtitle' => null,
    'value' => null,
    'gradient' => null
])

@php
    $baseClasses = 'bg-white rounded-2xl border border-neutral-100 transition-all duration-300';
    
    $variantClasses = [
        'default' => '',
        'gradient' => $gradient ? "bg-gradient-to-br {$gradient}" : 'bg-gradient-to-br from-white to-neutral-50',
        'metric' => 'bg-gradient-to-br from-white to-neutral-50',
        'alert' => 'border-l-4'
    ];
    
    $paddingClasses = [
        'sm' => 'p-4',
        'default' => 'p-6',
        'lg' => 'p-8'
    ];
    
    $shadowClasses = [
        'none' => '',
        'soft' => 'shadow-soft',
        'premium' => 'shadow-premium'
    ];
    
    $hoverClasses = $hover ? 'hover:shadow-premium hover:scale-105 group cursor-pointer' : '';
    
    $iconColorClasses = [
        'primary' => 'from-primary-500 to-primary-600',
        'emerald' => 'from-emerald-500 to-emerald-600',
        'amber' => 'from-amber-500 to-amber-600',
        'purple' => 'from-purple-500 to-purple-600',
        'rose' => 'from-rose-500 to-rose-600',
        'red' => 'from-red-500 to-red-600',
        'yellow' => 'from-yellow-500 to-yellow-600'
    ];
    
    // Validação para evitar erros de offset
    $variant = isset($variantClasses[$variant]) ? $variant : 'default';
    $padding = isset($paddingClasses[$padding]) ? $padding : 'default';
    $shadow = isset($shadowClasses[$shadow]) ? $shadow : 'soft';
    $iconColor = isset($iconColorClasses[$iconColor]) ? $iconColor : 'primary';
    
    $classes = $baseClasses . ' ' . $variantClasses[$variant] . ' ' . $paddingClasses[$padding] . ' ' . $shadowClasses[$shadow] . ' ' . $hoverClasses;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($variant === 'metric' && ($title || $value || $icon))
        <!-- Layout para cards de métricas -->
        <div class="flex items-center justify-between">
            <div>
                @if($title)
                    <p class="text-sm font-medium text-neutral-600 group-hover:text-neutral-700 font-inter mb-1">{{ $title }}</p>
                @endif
                @if($value)
                    <p class="text-3xl font-bold text-neutral-900 font-poppins">{{ $value }}</p>
                @endif
                @if($subtitle)
                    <p class="text-xs text-neutral-500 font-inter mt-1">{{ $subtitle }}</p>
                @endif
            </div>
            @if($icon)
                <div class="p-3 bg-gradient-to-r {{ $iconColorClasses[$iconColor] }} rounded-lg group-hover:shadow-lg transition-all duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $icon !!}
                    </svg>
                </div>
            @endif
        </div>
    @elseif($title || $subtitle || $icon)
        <!-- Layout padrão com header -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
                @if($title)
                    <h3 class="text-lg font-bold text-neutral-900 font-poppins mb-1">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-sm text-neutral-600 font-inter font-medium">{{ $subtitle }}</p>
                @endif
            </div>
            @if($icon)
                <div class="p-3 bg-gradient-to-r {{ $iconColorClasses[$iconColor] }} rounded-lg group-hover:shadow-lg transition-all duration-300 ml-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $icon !!}
                    </svg>
                </div>
            @endif
        </div>
    @endif
    
    <!-- Conteúdo principal -->
    @if($slot->isNotEmpty())
        <div class="{{ ($title || $subtitle || $icon) && $variant !== 'metric' ? 'mt-4' : '' }}">
            {{ $slot }}
        </div>
    @endif
</div>