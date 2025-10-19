{{--
    Componente: Dark Mode Toggle
    Descrição: Toggle para alternar entre modo claro e escuro
    Autor: Sistema de Design
    Data: 2024
    
    Props:
    - size: 'sm', 'md', 'lg' (padrão: 'md')
    - showLabel: boolean (padrão: true)
--}}

@props([
    'size' => 'md',
    'showLabel' => true
])

@php
    $baseClasses = 'dark-mode-toggle';
    
    $sizeClasses = [
        'sm' => 'dark-mode-toggle--sm',
        'md' => 'dark-mode-toggle--md',
        'lg' => 'dark-mode-toggle--lg'
    ];
    
    $classes = $baseClasses . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md']);
@endphp

<div class="{{ $classes }}" x-data="darkModeToggle()" x-init="init()">
    <button 
        type="button"
        class="dark-mode-toggle__button"
        @click="toggle()"
        :aria-pressed="isDark"
        :aria-label="isDark ? 'Ativar modo claro' : 'Ativar modo escuro'"
        role="switch"
        tabindex="0"
        @keydown.enter="toggle()"
        @keydown.space.prevent="toggle()"
        {{ $attributes }}
    >
        <!-- Ícone do Sol (Modo Claro) -->
        <svg 
            class="dark-mode-toggle__icon dark-mode-toggle__icon--sun" 
            x-show="!isDark"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            fill="none" 
            viewBox="0 0 24 24" 
            stroke="currentColor"
            aria-hidden="true"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        
        <!-- Ícone da Lua (Modo Escuro) -->
        <svg 
            class="dark-mode-toggle__icon dark-mode-toggle__icon--moon" 
            x-show="isDark"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            fill="none" 
            viewBox="0 0 24 24" 
            stroke="currentColor"
            aria-hidden="true"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
        
        @if($showLabel)
            <span class="dark-mode-toggle__label" x-text="isDark ? 'Modo Claro' : 'Modo Escuro'"></span>
        @endif
    </button>
</div>

<script>
function darkModeToggle() {
    return {
        isDark: false,
        
        init() {
            // Verifica preferência salva ou preferência do sistema
            this.isDark = localStorage.getItem('darkMode') === 'true' || 
                         (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            this.updateTheme();
        },
        
        toggle() {
            this.isDark = !this.isDark;
            this.updateTheme();
            localStorage.setItem('darkMode', this.isDark);
        },
        
        updateTheme() {
            if (this.isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
    }
}
</script>