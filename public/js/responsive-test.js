/**
 * Script para testar responsividade e performance do sistema
 * Inclui testes de breakpoints, animações e funcionalidades mobile
 */

class ResponsiveTestSuite {
    constructor() {
        this.breakpoints = {
            mobile: 480,
            tablet: 768,
            desktop: 1024,
            large: 1200
        };
        
        this.testResults = [];
        this.init();
    }
    
    /**
     * Inicializa os testes de responsividade
     */
    init() {
        this.createTestPanel();
        this.bindEvents();
        this.runInitialTests();
    }
    
    /**
     * Cria painel de testes flutuante
     */
    createTestPanel() {
        const panel = document.createElement('div');
        panel.id = 'responsive-test-panel';
        panel.innerHTML = `
            <div class="test-panel-header">
                <h4>Teste de Responsividade</h4>
                <button id="toggle-panel" class="btn-toggle">−</button>
            </div>
            <div class="test-panel-content">
                <div class="test-section">
                    <h5>Breakpoints</h5>
                    <div class="breakpoint-tests">
                        <button class="test-btn" data-width="480">Mobile (480px)</button>
                        <button class="test-btn" data-width="768">Tablet (768px)</button>
                        <button class="test-btn" data-width="1024">Desktop (1024px)</button>
                        <button class="test-btn" data-width="1200">Large (1200px)</button>
                    </div>
                </div>
                
                <div class="test-section">
                    <h5>Testes de Performance</h5>
                    <button id="test-animations" class="test-btn">Testar Animações</button>
                    <button id="test-upload" class="test-btn">Testar Upload</button>
                    <button id="test-forms" class="test-btn">Testar Formulários</button>
                </div>
                
                <div class="test-section">
                    <h5>Resultados</h5>
                    <div id="test-results" class="test-results"></div>
                </div>
            </div>
        `;
        
        // Estilos do painel
        const styles = `
            <style>
                #responsive-test-panel {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    width: 300px;
                    background: white;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                    z-index: 9999;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                    font-size: 14px;
                }
                
                .test-panel-header {
                    background: #007bff;
                    color: white;
                    padding: 12px 16px;
                    border-radius: 8px 8px 0 0;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                
                .test-panel-header h4 {
                    margin: 0;
                    font-size: 16px;
                }
                
                .btn-toggle {
                    background: none;
                    border: none;
                    color: white;
                    font-size: 18px;
                    cursor: pointer;
                    padding: 0;
                    width: 24px;
                    height: 24px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                
                .test-panel-content {
                    padding: 16px;
                    max-height: 400px;
                    overflow-y: auto;
                }
                
                .test-section {
                    margin-bottom: 20px;
                }
                
                .test-section h5 {
                    margin: 0 0 10px 0;
                    font-size: 14px;
                    font-weight: 600;
                    color: #333;
                }
                
                .breakpoint-tests {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 8px;
                }
                
                .test-btn {
                    background: #f8f9fa;
                    border: 1px solid #dee2e6;
                    border-radius: 4px;
                    padding: 8px 12px;
                    cursor: pointer;
                    font-size: 12px;
                    transition: all 0.2s;
                }
                
                .test-btn:hover {
                    background: #e9ecef;
                    border-color: #adb5bd;
                }
                
                .test-btn.active {
                    background: #007bff;
                    color: white;
                    border-color: #007bff;
                }
                
                .test-results {
                    max-height: 150px;
                    overflow-y: auto;
                    font-size: 12px;
                }
                
                .test-result {
                    padding: 6px 8px;
                    margin-bottom: 4px;
                    border-radius: 4px;
                    border-left: 3px solid;
                }
                
                .test-result.success {
                    background: #d4edda;
                    border-color: #28a745;
                    color: #155724;
                }
                
                .test-result.warning {
                    background: #fff3cd;
                    border-color: #ffc107;
                    color: #856404;
                }
                
                .test-result.error {
                    background: #f8d7da;
                    border-color: #dc3545;
                    color: #721c24;
                }
                
                .panel-collapsed .test-panel-content {
                    display: none;
                }
                
                @media (max-width: 768px) {
                    #responsive-test-panel {
                        width: calc(100vw - 40px);
                        right: 20px;
                        left: 20px;
                    }
                }
            </style>
        `;
        
        document.head.insertAdjacentHTML('beforeend', styles);
        document.body.appendChild(panel);
    }
    
    /**
     * Vincula eventos aos botões de teste
     */
    bindEvents() {
        // Toggle do painel
        document.getElementById('toggle-panel').addEventListener('click', () => {
            const panel = document.getElementById('responsive-test-panel');
            panel.classList.toggle('panel-collapsed');
            const btn = document.getElementById('toggle-panel');
            btn.textContent = panel.classList.contains('panel-collapsed') ? '+' : '−';
        });
        
        // Testes de breakpoint
        document.querySelectorAll('[data-width]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const width = parseInt(e.target.dataset.width);
                this.testBreakpoint(width);
            });
        });
        
        // Testes de performance
        document.getElementById('test-animations').addEventListener('click', () => {
            this.testAnimations();
        });
        
        document.getElementById('test-upload').addEventListener('click', () => {
            this.testUploadComponents();
        });
        
        document.getElementById('test-forms').addEventListener('click', () => {
            this.testFormResponsiveness();
        });
    }
    
    /**
     * Executa testes iniciais
     */
    runInitialTests() {
        this.addResult('info', 'Iniciando testes de responsividade...');
        this.testCurrentBreakpoint();
        this.testImageUploaders();
        this.testTabNavigation();
    }
    
    /**
     * Testa breakpoint específico
     */
    testBreakpoint(width) {
        // Simula mudança de viewport
        const viewport = document.querySelector('meta[name="viewport"]');
        if (viewport) {
            viewport.setAttribute('content', `width=${width}, initial-scale=1`);
        }
        
        // Força recálculo de layout
        window.dispatchEvent(new Event('resize'));
        
        setTimeout(() => {
            this.validateBreakpoint(width);
        }, 500);
    }
    
    /**
     * Valida comportamento no breakpoint
     */
    validateBreakpoint(width) {
        const issues = [];
        
        // Testa overflow horizontal
        if (document.body.scrollWidth > window.innerWidth) {
            issues.push('Overflow horizontal detectado');
        }
        
        // Testa elementos muito pequenos para touch
        const touchTargets = document.querySelectorAll('button, .btn, input[type="file"]');
        touchTargets.forEach(target => {
            const rect = target.getBoundingClientRect();
            if (width <= 768 && (rect.width < 44 || rect.height < 44)) {
                issues.push(`Elemento muito pequeno para touch: ${target.tagName}`);
            }
        });
        
        // Testa visibilidade de elementos importantes
        const importantElements = document.querySelectorAll('.card-header, .nav-tabs, .btn-primary');
        importantElements.forEach(element => {
            if (window.getComputedStyle(element).display === 'none' && width > 480) {
                issues.push(`Elemento importante oculto: ${element.className}`);
            }
        });
        
        if (issues.length === 0) {
            this.addResult('success', `Breakpoint ${width}px: ✓ Sem problemas detectados`);
        } else {
            issues.forEach(issue => {
                this.addResult('warning', `Breakpoint ${width}px: ${issue}`);
            });
        }
    }
    
    /**
     * Testa breakpoint atual
     */
    testCurrentBreakpoint() {
        const width = window.innerWidth;
        let breakpoint = 'large';
        
        if (width <= this.breakpoints.mobile) breakpoint = 'mobile';
        else if (width <= this.breakpoints.tablet) breakpoint = 'tablet';
        else if (width <= this.breakpoints.desktop) breakpoint = 'desktop';
        
        this.addResult('info', `Breakpoint atual: ${breakpoint} (${width}px)`);
    }
    
    /**
     * Testa componentes de upload
     */
    testImageUploaders() {
        const uploaders = document.querySelectorAll('.image-uploader-container');
        
        if (uploaders.length === 0) {
            this.addResult('warning', 'Nenhum componente de upload encontrado');
            return;
        }
        
        uploaders.forEach((uploader, index) => {
            const rect = uploader.getBoundingClientRect();
            if (rect.width < 200) {
                this.addResult('warning', `Uploader ${index + 1}: Largura muito pequena (${Math.round(rect.width)}px)`);
            } else {
                this.addResult('success', `Uploader ${index + 1}: ✓ Dimensões adequadas`);
            }
        });
    }
    
    /**
     * Testa navegação por abas
     */
    testTabNavigation() {
        const tabs = document.querySelectorAll('.nav-tabs .nav-link');
        const tabContent = document.querySelectorAll('.tab-pane');
        
        if (tabs.length !== tabContent.length) {
            this.addResult('error', 'Número de abas não corresponde ao conteúdo');
            return;
        }
        
        this.addResult('success', `✓ ${tabs.length} abas configuradas corretamente`);
    }
    
    /**
     * Testa animações e performance
     */
    testAnimations() {
        this.addResult('info', 'Testando performance de animações...');
        
        const startTime = performance.now();
        let frameCount = 0;
        
        const testElement = document.createElement('div');
        testElement.style.cssText = `
            position: fixed;
            top: -100px;
            left: -100px;
            width: 50px;
            height: 50px;
            background: red;
            transition: transform 1s ease;
        `;
        document.body.appendChild(testElement);
        
        // Força animação
        requestAnimationFrame(() => {
            testElement.style.transform = 'translateX(200px)';
        });
        
        const measureFrames = () => {
            frameCount++;
            if (performance.now() - startTime < 1000) {
                requestAnimationFrame(measureFrames);
            } else {
                const fps = frameCount;
                document.body.removeChild(testElement);
                
                if (fps >= 55) {
                    this.addResult('success', `✓ Performance de animação: ${fps} FPS`);
                } else if (fps >= 30) {
                    this.addResult('warning', `Performance moderada: ${fps} FPS`);
                } else {
                    this.addResult('error', `Performance baixa: ${fps} FPS`);
                }
            }
        };
        
        requestAnimationFrame(measureFrames);
    }
    
    /**
     * Testa componentes de upload
     */
    testUploadComponents() {
        this.addResult('info', 'Testando componentes de upload...');
        
        // Testa se ImageUploader está disponível
        if (typeof ImageUploader === 'undefined') {
            this.addResult('error', 'Classe ImageUploader não encontrada');
            return;
        }
        
        // Testa instanciação
        try {
            const testUploader = new ImageUploader('test-container', {
                maxFileSize: 1024000,
                allowedTypes: ['image/jpeg', 'image/png']
            });
            this.addResult('success', '✓ ImageUploader instanciado com sucesso');
        } catch (error) {
            this.addResult('error', `Erro ao instanciar ImageUploader: ${error.message}`);
        }
    }
    
    /**
     * Testa responsividade dos formulários
     */
    testFormResponsiveness() {
        this.addResult('info', 'Testando responsividade dos formulários...');
        
        const forms = document.querySelectorAll('form');
        const inputs = document.querySelectorAll('input, textarea, select');
        
        let issues = 0;
        
        inputs.forEach(input => {
            const rect = input.getBoundingClientRect();
            const computedStyle = window.getComputedStyle(input);
            
            // Verifica se inputs são muito pequenos em mobile
            if (window.innerWidth <= 768 && rect.height < 40) {
                this.addResult('warning', `Input muito pequeno para mobile: ${input.name || input.type}`);
                issues++;
            }
            
            // Verifica se há overflow
            if (rect.width > window.innerWidth - 40) {
                this.addResult('warning', `Input muito largo: ${input.name || input.type}`);
                issues++;
            }
        });
        
        if (issues === 0) {
            this.addResult('success', `✓ ${inputs.length} inputs testados sem problemas`);
        } else {
            this.addResult('warning', `${issues} problemas encontrados em ${inputs.length} inputs`);
        }
    }
    
    /**
     * Adiciona resultado ao painel
     */
    addResult(type, message) {
        const resultsContainer = document.getElementById('test-results');
        const result = document.createElement('div');
        result.className = `test-result ${type}`;
        result.textContent = `${new Date().toLocaleTimeString()}: ${message}`;
        
        resultsContainer.appendChild(result);
        resultsContainer.scrollTop = resultsContainer.scrollHeight;
        
        // Limita a 50 resultados
        while (resultsContainer.children.length > 50) {
            resultsContainer.removeChild(resultsContainer.firstChild);
        }
    }
}

// Inicializa os testes quando a página carrega
document.addEventListener('DOMContentLoaded', () => {
    // Aguarda um pouco para garantir que todos os componentes foram carregados
    setTimeout(() => {
        new ResponsiveTestSuite();
    }, 1000);
});

// Testes automáticos em mudanças de viewport
window.addEventListener('resize', debounce(() => {
    if (window.responsiveTestSuite) {
        window.responsiveTestSuite.testCurrentBreakpoint();
    }
}, 300));

/**
 * Função debounce para otimizar eventos de resize
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}