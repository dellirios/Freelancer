/**
 * Configurações padrão para SweetAlert2
 * Centraliza todas as configurações e estilos dos alertas
 */

// Configurações padrão do SweetAlert2
const defaultConfig = {
    customClass: {
        confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 mr-2',
        cancelButton: 'bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200',
        popup: 'rounded-lg shadow-xl',
        title: 'text-gray-800 font-semibold',
        content: 'text-gray-600'
    },
    buttonsStyling: false,
    reverseButtons: true,
    focusConfirm: false,
    allowOutsideClick: false,
    allowEscapeKey: true
};

// Configurações específicas por tipo de alerta
const alertConfigs = {
    success: {
        icon: 'success',
        iconColor: '#10B981',
        confirmButtonText: 'OK',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: true
    },
    error: {
        icon: 'error',
        iconColor: '#EF4444',
        confirmButtonText: 'Entendi',
        showConfirmButton: true
    },
    warning: {
        icon: 'warning',
        iconColor: '#F59E0B',
        confirmButtonText: 'OK',
        showConfirmButton: true
    },
    info: {
        icon: 'info',
        iconColor: '#3B82F6',
        confirmButtonText: 'OK',
        showConfirmButton: true
    },
    question: {
        icon: 'question',
        iconColor: '#6366F1',
        showCancelButton: true,
        confirmButtonText: 'Sim',
        cancelButtonText: 'Cancelar'
    }
};

/**
 * Função para exibir alertas de sucesso
 */
window.showSuccessAlert = function(title, text = '') {
    return Swal.fire({
        ...defaultConfig,
        ...alertConfigs.success,
        title: title,
        text: text
    });
};

/**
 * Função para exibir alertas de erro
 */
window.showErrorAlert = function(title, text = '') {
    return Swal.fire({
        ...defaultConfig,
        ...alertConfigs.error,
        title: title,
        text: text
    });
};

/**
 * Função para exibir alertas de aviso
 */
window.showWarningAlert = function(title, text = '') {
    return Swal.fire({
        ...defaultConfig,
        ...alertConfigs.warning,
        title: title,
        text: text
    });
};

/**
 * Função para exibir alertas informativos
 */
window.showInfoAlert = function(title, text = '') {
    return Swal.fire({
        ...defaultConfig,
        ...alertConfigs.info,
        title: title,
        text: text
    });
};

/**
 * Função para exibir alertas de confirmação
 */
window.showConfirmAlert = function(title, text = '', confirmText = 'Sim', cancelText = 'Cancelar') {
    return Swal.fire({
        ...defaultConfig,
        ...alertConfigs.question,
        title: title,
        text: text,
        confirmButtonText: confirmText,
        cancelButtonText: cancelText
    });
};

/**
 * Função personalizada para confirmação de exclusão com detalhes
 */
window.showDeleteConfirmation = function(itemName, relatedItems = [], relatedCount = 0) {
    let html = '';
    
    if (relatedCount > 0) {
        html = `
            <div class="text-left">
                <p class="mb-4 text-gray-700">
                    Não é possível excluir <strong>"${itemName}"</strong> porque está sendo utilizado em 
                    <strong>${relatedCount}</strong> coquetel${relatedCount > 1 ? 'éis' : ''}:
                </p>
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <ul class="list-disc list-inside space-y-1 text-sm text-gray-600">
                        ${relatedItems.slice(0, 3).map(item => `<li>${item}</li>`).join('')}
                        ${relatedCount > 3 ? `<li class="text-gray-500">... e mais ${relatedCount - 3} coquetel${relatedCount - 3 > 1 ? 'éis' : ''}</li>` : ''}
                    </ul>
                </div>
                <p class="text-sm text-blue-600">
                    <strong>Dica:</strong> Para excluir este item, primeiro remova-o dos coquetéis ou exclua os coquetéis que o utilizam.
                </p>
            </div>
        `;
        
        return Swal.fire({
            ...defaultConfig,
            icon: 'warning',
            iconColor: '#F59E0B',
            title: 'Item não pode ser excluído',
            html: html,
            confirmButtonText: 'Entendi',
            showConfirmButton: true,
            showCancelButton: false,
            customClass: {
                ...defaultConfig.customClass,
                popup: 'rounded-lg shadow-xl max-w-md'
            }
        }).then(() => false);
    }
    
    return Swal.fire({
        ...defaultConfig,
        ...alertConfigs.question,
        title: 'Confirmar exclusão',
        html: `
            <p class="text-gray-700 mb-2">
                Tem certeza que deseja excluir <strong>"${itemName}"</strong>?
            </p>
            <p class="text-sm text-red-600">
                Esta ação não pode ser desfeita.
            </p>
        `,
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar',
        customClass: {
            ...defaultConfig.customClass,
            confirmButton: 'bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-200 mr-2'
        }
    });
};

/**
 * Função para exibir toast notifications
 */
window.showToast = function(title, icon = 'success', position = 'top-end') {
    const Toast = Swal.mixin({
        toast: true,
        position: position,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        },
        customClass: {
            popup: 'rounded-lg shadow-lg'
        }
    });

    return Toast.fire({
        icon: icon,
        title: title
    });
};