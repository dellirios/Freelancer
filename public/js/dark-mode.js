/**
 * Sistema de Alternância do Modo Escuro
 * 
 * Este script gerencia a alternância entre modo claro e escuro,
 * salvando a preferência do usuário no localStorage e aplicando
 * as classes CSS apropriadas.
 * 
 * @author Sistema de Gestão de Eventos
 * @version 1.0.0
 */

class DarkModeManager {
    constructor() {
        this.darkModeKey = 'darkMode';
        this.darkClass = 'dark';
        this.init();
    }

    /**
     * Inicializa o gerenciador de modo escuro
     * Verifica a preferência salva e aplica o tema apropriado
     */
    init() {
        // Verifica se há preferência salva no localStorage
        const savedTheme = localStorage.getItem(this.darkModeKey);
        
        // Se não há preferência salva, usa a preferência do sistema
        if (savedTheme === null) {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            this.setDarkMode(prefersDark);
        } else {
            // Aplica a preferência salva
            this.setDarkMode(savedTheme === 'true');
        }

        // Escuta mudanças na preferência do sistema
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            // Só aplica se não há preferência manual salva
            if (localStorage.getItem(this.darkModeKey) === null) {
                this.setDarkMode(e.matches);
            }
        });

        // Inicializa os toggles após o DOM estar carregado
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.initializeToggles());
        } else {
            this.initializeToggles();
        }
    }

    /**
     * Define o modo escuro ativo ou inativo
     * @param {boolean} isDark - Se o modo escuro deve estar ativo
     */
    setDarkMode(isDark) {
        const html = document.documentElement;
        
        if (isDark) {
            html.classList.add(this.darkClass);
        } else {
            html.classList.remove(this.darkClass);
        }

        // Salva a preferência no localStorage
        localStorage.setItem(this.darkModeKey, isDark.toString());
        
        // Atualiza todos os toggles na página
        this.updateToggles(isDark);
        
        // Dispara evento customizado para outros scripts
        window.dispatchEvent(new CustomEvent('darkModeChanged', {
            detail: { isDark }
        }));
    }

    /**
     * Alterna entre modo claro e escuro
     */
    toggle() {
        const isDark = this.isDarkMode();
        this.setDarkMode(!isDark);
    }

    /**
     * Verifica se o modo escuro está ativo
     * @returns {boolean} True se o modo escuro estiver ativo
     */
    isDarkMode() {
        return document.documentElement.classList.contains(this.darkClass);
    }

    /**
     * Inicializa todos os toggles de modo escuro na página
     */
    initializeToggles() {
        // Seleciona todos os elementos com atributo data-dark-toggle
        const toggles = document.querySelectorAll('[data-dark-toggle]');
        
        toggles.forEach(toggle => {
            // Remove listeners existentes para evitar duplicação
            toggle.removeEventListener('click', this.handleToggleClick.bind(this));
            toggle.removeEventListener('change', this.handleToggleChange.bind(this));
            
            // Adiciona o listener apropriado baseado no tipo de elemento
            if (toggle.type === 'checkbox') {
                toggle.addEventListener('change', this.handleToggleChange.bind(this));
            } else {
                toggle.addEventListener('click', this.handleToggleClick.bind(this));
            }
        });

        // Atualiza o estado inicial dos toggles
        this.updateToggles(this.isDarkMode());
    }

    /**
     * Manipula cliques em botões de toggle
     * @param {Event} event - Evento de clique
     */
    handleToggleClick(event) {
        event.preventDefault();
        this.toggle();
    }

    /**
     * Manipula mudanças em checkboxes de toggle
     * @param {Event} event - Evento de mudança
     */
    handleToggleChange(event) {
        this.setDarkMode(event.target.checked);
    }

    /**
     * Atualiza o estado visual de todos os toggles
     * @param {boolean} isDark - Se o modo escuro está ativo
     */
    updateToggles(isDark) {
        const toggles = document.querySelectorAll('[data-dark-toggle]');
        
        toggles.forEach(toggle => {
            if (toggle.type === 'checkbox') {
                toggle.checked = isDark;
            }
            
            // Atualiza classes CSS para toggles customizados
            const toggleSwitch = toggle.querySelector('.toggle-switch');
            if (toggleSwitch) {
                if (isDark) {
                    toggleSwitch.classList.add('translate-x-4', 'bg-primary-accent');
                    toggleSwitch.classList.remove('translate-x-0', 'bg-white');
                } else {
                    toggleSwitch.classList.add('translate-x-0', 'bg-white');
                    toggleSwitch.classList.remove('translate-x-4', 'bg-primary-accent');
                }
            }

            // Atualiza o background do container do toggle
            const toggleBg = toggle.querySelector('.toggle-bg');
            if (toggleBg) {
                if (isDark) {
                    toggleBg.classList.add('bg-primary-accent');
                    toggleBg.classList.remove('bg-neutral-200');
                } else {
                    toggleBg.classList.add('bg-neutral-200');
                    toggleBg.classList.remove('bg-primary-accent');
                }
            }
        });
    }

    /**
     * Remove a preferência salva e volta para a preferência do sistema
     */
    resetToSystemPreference() {
        localStorage.removeItem(this.darkModeKey);
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        this.setDarkMode(prefersDark);
    }

    /**
     * Obtém o estado atual do tema
     * @returns {Object} Objeto com informações do tema atual
     */
    getThemeInfo() {
        const isDark = this.isDarkMode();
        const savedPreference = localStorage.getItem(this.darkModeKey);
        const systemPreference = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        return {
            current: isDark ? 'dark' : 'light',
            saved: savedPreference,
            system: systemPreference ? 'dark' : 'light',
            isUsingSystemPreference: savedPreference === null
        };
    }
}

// Inicializa o gerenciador de modo escuro globalmente
const darkModeManager = new DarkModeManager();

// Expõe funções úteis no escopo global para uso em outros scripts
window.darkMode = {
    toggle: () => darkModeManager.toggle(),
    set: (isDark) => darkModeManager.setDarkMode(isDark),
    get: () => darkModeManager.isDarkMode(),
    reset: () => darkModeManager.resetToSystemPreference(),
    info: () => darkModeManager.getThemeInfo()
};

// Adiciona suporte para atalho de teclado (Ctrl/Cmd + Shift + D)
document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.shiftKey && event.key === 'D') {
        event.preventDefault();
        darkModeManager.toggle();
    }
});

// Log de inicialização (apenas em desenvolvimento)
if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
    console.log('🌙 Dark Mode Manager initialized');
    console.log('Current theme:', darkModeManager.getThemeInfo());
    console.log('Use Ctrl+Shift+D to toggle dark mode');
}