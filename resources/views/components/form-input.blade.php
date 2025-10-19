{{--
    Componente: Form Input
    Descrição: Campo de entrada de formulário seguindo o Design System
    Autor: Sistema de Design
    Data: 2024
    
    Props:
    - type: 'text', 'email', 'password', 'number', 'tel', 'url' (padrão: 'text')
    - size: 'sm', 'md', 'lg' (padrão: 'md')
    - state: 'default', 'error', 'success' (padrão: 'default')
    - label: string (padrão: '')
    - placeholder: string (padrão: '')
    - required: boolean (padrão: false)
    - disabled: boolean (padrão: false)
    - helpText: string (padrão: '')
    - errorMessage: string (padrão: '')
--}}

@props([
    'type' => 'text',
    'size' => 'md',
    'state' => 'default',
    'label' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'helpText' => '',
    'errorMessage' => '',
    'id' => null
])

@php
    $inputId = $id ?? 'input-' . uniqid();
    
    $baseClasses = 'form-input';
    
    $sizeClasses = [
        'sm' => 'form-input--sm',
        'md' => 'form-input--md',
        'lg' => 'form-input--lg'
    ];
    
    $stateClasses = [
        'default' => 'form-input--default',
        'error' => 'form-input--error',
        'success' => 'form-input--success'
    ];
    
    $classes = $baseClasses . ' ' . 
               ($sizeClasses[$size] ?? $sizeClasses['md']) . ' ' .
               ($stateClasses[$state] ?? $stateClasses['default']);
    
    if ($disabled) {
        $classes .= ' form-input--disabled';
    }
@endphp

<div class="form-field">
    @if($label)
        <label for="{{ $inputId }}" class="form-label {{ $required ? 'form-label--required' : '' }}">
            {{ $label }}
        </label>
    @endif
    
    <div class="form-input-wrapper">
        <input 
            {{ $attributes->merge([
                'type' => $type,
                'id' => $inputId,
                'class' => $classes,
                'placeholder' => $placeholder,
                'required' => $required,
                'disabled' => $disabled,
                'aria-describedby' => $helpText || $errorMessage ? $inputId . '-description' : null,
                'aria-invalid' => $state === 'error' ? 'true' : 'false'
            ]) }}
        />
        
        @if($state === 'error' && $errorMessage)
            <div class="form-input-icon form-input-icon--error" aria-hidden="true">
                <svg class="form-input-icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        @elseif($state === 'success')
            <div class="form-input-icon form-input-icon--success" aria-hidden="true">
                <svg class="form-input-icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
        @endif
    </div>
    
    @if($helpText || $errorMessage)
        <div id="{{ $inputId }}-description" class="form-description">
            @if($state === 'error' && $errorMessage)
                <span class="form-description--error">{{ $errorMessage }}</span>
            @else
                <span class="form-description--help">{{ $helpText }}</span>
            @endif
        </div>
    @endif
</div>