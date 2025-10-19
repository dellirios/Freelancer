/**
 * Componente de Upload de Imagens com Drag & Drop
 * Fornece funcionalidades avançadas de upload com preview, validação e otimização
 * 
 * @author Sistema DRINK IT
 * @version 1.0.0
 */
class ImageUploader {
    /**
     * Construtor do componente de upload
     * 
     * @param {string} containerId - ID do container principal
     * @param {Object} options - Opções de configuração
     */
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        this.options = {
            maxFileSize: options.maxFileSize || 2048000, // 2MB
            allowedTypes: options.allowedTypes || ['image/jpeg', 'image/png', 'image/webp'],
            maxWidth: options.maxWidth || 800,
            maxHeight: options.maxHeight || 600,
            quality: options.quality || 0.85,
            ...options
        };
        
        this.files = [];
        this.init();
    }
    
    /**
     * Inicializa o componente de upload
     * 
     * @return {void}
     */
    init() {
        this.createUploadArea();
        this.bindEvents();
    }
    
    /**
     * Cria a área de upload com drag & drop
     * 
     * @return {void}
     */
    createUploadArea() {
        const uploadArea = document.createElement('div');
        uploadArea.className = 'image-upload-area';
        uploadArea.innerHTML = `
            <div class="upload-zone" id="upload-zone-${this.container.id}">
                <div class="upload-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7,10 12,15 17,10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                </div>
                <div class="upload-text">
                    <p class="primary-text">Arraste e solte suas imagens aqui</p>
                    <p class="secondary-text">ou <span class="browse-link">clique para selecionar</span></p>
                    <p class="info-text">Formatos aceitos: JPG, PNG, WEBP • Máximo: 2MB</p>
                </div>
                <input type="file" id="file-input-${this.container.id}" multiple accept="image/*" style="display: none;">
            </div>
            <div class="upload-progress" id="upload-progress-${this.container.id}" style="display: none;">
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <span class="progress-text">0%</span>
            </div>
            <div class="image-previews" id="image-previews-${this.container.id}"></div>
        `;
        
        this.container.appendChild(uploadArea);
        
        // Adicionar estilos CSS
        this.addStyles();
    }
    
    /**
     * Adiciona estilos CSS para o componente
     * 
     * @return {void}
     */
    addStyles() {
        if (document.getElementById('image-uploader-styles')) return;
        
        const styles = document.createElement('style');
        styles.id = 'image-uploader-styles';
        styles.textContent = `
            .image-upload-area {
                width: 100%;
                margin-bottom: 20px;
            }
            
            .upload-zone {
                border: 2px dashed #e2e8f0;
                border-radius: 12px;
                padding: 40px 20px;
                text-align: center;
                background: #f8fafc;
                transition: all 0.3s ease;
                cursor: pointer;
                position: relative;
            }
            
            .upload-zone:hover {
                border-color: #6366f1;
                background: #f0f4ff;
            }
            
            .upload-zone.drag-over {
                border-color: #6366f1;
                background: #e0e7ff;
                transform: scale(1.02);
            }
            
            .upload-icon {
                color: #94a3b8;
                margin-bottom: 16px;
            }
            
            .upload-zone:hover .upload-icon {
                color: #6366f1;
            }
            
            .primary-text {
                font-size: 18px;
                font-weight: 600;
                color: #1e293b;
                margin-bottom: 8px;
            }
            
            .secondary-text {
                font-size: 14px;
                color: #64748b;
                margin-bottom: 8px;
            }
            
            .browse-link {
                color: #6366f1;
                font-weight: 500;
                text-decoration: underline;
            }
            
            .info-text {
                font-size: 12px;
                color: #94a3b8;
            }
            
            .upload-progress {
                margin: 20px 0;
                padding: 16px;
                background: #f1f5f9;
                border-radius: 8px;
            }
            
            .progress-bar {
                width: 100%;
                height: 8px;
                background: #e2e8f0;
                border-radius: 4px;
                overflow: hidden;
                margin-bottom: 8px;
            }
            
            .progress-fill {
                height: 100%;
                background: linear-gradient(90deg, #6366f1, #8b5cf6);
                width: 0%;
                transition: width 0.3s ease;
            }
            
            .progress-text {
                font-size: 14px;
                font-weight: 500;
                color: #475569;
            }
            
            .image-previews {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 16px;
                margin-top: 20px;
            }
            
            .image-preview {
                position: relative;
                border-radius: 8px;
                overflow: hidden;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
            }
            
            .preview-image {
                width: 100%;
                height: 120px;
                object-fit: cover;
            }
            
            .preview-info {
                padding: 12px;
                background: white;
            }
            
            .preview-name {
                font-size: 12px;
                font-weight: 500;
                color: #1e293b;
                margin-bottom: 4px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            .preview-size {
                font-size: 11px;
                color: #64748b;
            }
            
            .preview-remove {
                position: absolute;
                top: 8px;
                right: 8px;
                width: 24px;
                height: 24px;
                background: rgba(239, 68, 68, 0.9);
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                transition: all 0.2s ease;
            }
            
            .preview-remove:hover {
                background: #dc2626;
                transform: scale(1.1);
            }
            
            .upload-error {
                background: #fef2f2;
                border: 1px solid #fecaca;
                color: #dc2626;
                padding: 12px;
                border-radius: 8px;
                margin-top: 12px;
                font-size: 14px;
            }
        `;
        
        document.head.appendChild(styles);
    }
    
    /**
     * Vincula eventos do componente
     * 
     * @return {void}
     */
    bindEvents() {
        const uploadZone = document.getElementById(`upload-zone-${this.container.id}`);
        const fileInput = document.getElementById(`file-input-${this.container.id}`);
        
        // Eventos de drag & drop
        uploadZone.addEventListener('dragover', this.handleDragOver.bind(this));
        uploadZone.addEventListener('dragleave', this.handleDragLeave.bind(this));
        uploadZone.addEventListener('drop', this.handleDrop.bind(this));
        
        // Evento de clique para abrir seletor
        uploadZone.addEventListener('click', () => fileInput.click());
        
        // Evento de seleção de arquivo
        fileInput.addEventListener('change', this.handleFileSelect.bind(this));
    }
    
    /**
     * Manipula evento de arrastar sobre a zona
     * 
     * @param {Event} e - Evento de drag
     * @return {void}
     */
    handleDragOver(e) {
        e.preventDefault();
        e.stopPropagation();
        e.currentTarget.classList.add('drag-over');
    }
    
    /**
     * Manipula evento de sair da zona de drag
     * 
     * @param {Event} e - Evento de drag
     * @return {void}
     */
    handleDragLeave(e) {
        e.preventDefault();
        e.stopPropagation();
        e.currentTarget.classList.remove('drag-over');
    }
    
    /**
     * Manipula evento de soltar arquivo
     * 
     * @param {Event} e - Evento de drop
     * @return {void}
     */
    handleDrop(e) {
        e.preventDefault();
        e.stopPropagation();
        e.currentTarget.classList.remove('drag-over');
        
        const files = Array.from(e.dataTransfer.files);
        this.processFiles(files);
    }
    
    /**
     * Manipula seleção de arquivos via input
     * 
     * @param {Event} e - Evento de change
     * @return {void}
     */
    handleFileSelect(e) {
        const files = Array.from(e.target.files);
        this.processFiles(files);
    }
    
    /**
     * Processa arquivos selecionados
     * 
     * @param {Array} files - Lista de arquivos
     * @return {void}
     */
    processFiles(files) {
        const validFiles = files.filter(file => this.validateFile(file));
        
        validFiles.forEach(file => {
            this.optimizeImage(file).then(optimizedFile => {
                this.addFilePreview(optimizedFile);
                this.files.push(optimizedFile);
            }).catch(error => {
                this.showError(`Erro ao processar ${file.name}: ${error.message}`);
            });
        });
    }
    
    /**
     * Valida arquivo selecionado
     * 
     * @param {File} file - Arquivo a ser validado
     * @return {boolean} - True se válido
     */
    validateFile(file) {
        // Verificar tipo
        if (!this.options.allowedTypes.includes(file.type)) {
            this.showError(`Tipo de arquivo não permitido: ${file.name}`);
            return false;
        }
        
        // Verificar tamanho
        if (file.size > this.options.maxFileSize) {
            this.showError(`Arquivo muito grande: ${file.name} (máximo: ${this.formatFileSize(this.options.maxFileSize)})`);
            return false;
        }
        
        return true;
    }
    
    /**
     * Otimiza imagem antes do upload
     * 
     * @param {File} file - Arquivo de imagem
     * @return {Promise<File>} - Arquivo otimizado
     */
    optimizeImage(file) {
        return new Promise((resolve, reject) => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();
            
            img.onload = () => {
                // Calcular novas dimensões
                let { width, height } = this.calculateDimensions(img.width, img.height);
                
                canvas.width = width;
                canvas.height = height;
                
                // Desenhar imagem redimensionada
                ctx.drawImage(img, 0, 0, width, height);
                
                // Converter para blob
                canvas.toBlob(blob => {
                    if (blob) {
                        const optimizedFile = new File([blob], file.name, {
                            type: file.type,
                            lastModified: Date.now()
                        });
                        resolve(optimizedFile);
                    } else {
                        reject(new Error('Falha na otimização da imagem'));
                    }
                }, file.type, this.options.quality);
            };
            
            img.onerror = () => reject(new Error('Falha ao carregar imagem'));
            img.src = URL.createObjectURL(file);
        });
    }
    
    /**
     * Calcula dimensões otimizadas mantendo proporção
     * 
     * @param {number} originalWidth - Largura original
     * @param {number} originalHeight - Altura original
     * @return {Object} - Novas dimensões
     */
    calculateDimensions(originalWidth, originalHeight) {
        const maxWidth = this.options.maxWidth;
        const maxHeight = this.options.maxHeight;
        
        if (originalWidth <= maxWidth && originalHeight <= maxHeight) {
            return { width: originalWidth, height: originalHeight };
        }
        
        const ratio = Math.min(maxWidth / originalWidth, maxHeight / originalHeight);
        
        return {
            width: Math.round(originalWidth * ratio),
            height: Math.round(originalHeight * ratio)
        };
    }
    
    /**
     * Adiciona preview do arquivo
     * 
     * @param {File} file - Arquivo para preview
     * @return {void}
     */
    addFilePreview(file) {
        const previewsContainer = document.getElementById(`image-previews-${this.container.id}`);
        const previewElement = document.createElement('div');
        previewElement.className = 'image-preview';
        
        const reader = new FileReader();
        reader.onload = (e) => {
            previewElement.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="preview-image">
                <div class="preview-info">
                    <div class="preview-name">${file.name}</div>
                    <div class="preview-size">${this.formatFileSize(file.size)}</div>
                </div>
                <button class="preview-remove" onclick="this.parentElement.remove()">×</button>
            `;
        };
        reader.readAsDataURL(file);
        
        previewsContainer.appendChild(previewElement);
    }
    
    /**
     * Formata tamanho do arquivo
     * 
     * @param {number} bytes - Tamanho em bytes
     * @return {string} - Tamanho formatado
     */
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    /**
     * Exibe mensagem de erro
     * 
     * @param {string} message - Mensagem de erro
     * @return {void}
     */
    showError(message) {
        const existingError = this.container.querySelector('.upload-error');
        if (existingError) {
            existingError.remove();
        }
        
        const errorElement = document.createElement('div');
        errorElement.className = 'upload-error';
        errorElement.textContent = message;
        
        this.container.appendChild(errorElement);
        
        setTimeout(() => {
            errorElement.remove();
        }, 5000);
    }
    
    /**
     * Retorna arquivos selecionados
     * 
     * @return {Array} - Lista de arquivos
     */
    getFiles() {
        return this.files;
    }
    
    /**
     * Limpa arquivos selecionados
     * 
     * @return {void}
     */
    clearFiles() {
        this.files = [];
        const previewsContainer = document.getElementById(`image-previews-${this.container.id}`);
        previewsContainer.innerHTML = '';
    }
}

// Exportar para uso global
window.ImageUploader = ImageUploader;