/**
 * Funções JavaScript para navegação global
 * Este arquivo contém funções que são utilizadas em toda a aplicação
 */

/**
 * Função global para seleção de evento via navegação
 * Redireciona para a página de relatórios com o tipo específico
 * @param {string} tipoRelatorio - Tipo do relatório (coqueteis-detalhado, itens-extras, etc.)
 */
function selecionarEventoParaRelatorio(tipoRelatorio) {
    // Redireciona para a página de relatórios com o tipo específico
    const url = `/relatorios?tipo=${tipoRelatorio}`;
    window.location.href = url;
}

/**
 * Função alternativa que abre o seletor de evento se estiver na página de relatórios
 * @param {string} tipoRelatorio - Tipo do relatório
 */
function abrirSeletorEventoSeDisponivel(tipoRelatorio) {
    // Verifica se a função abrirSeletorEvento existe (página de relatórios)
    if (typeof abrirSeletorEvento === 'function') {
        abrirSeletorEvento(tipoRelatorio);
    } else {
        // Se não estiver na página de relatórios, redireciona
        selecionarEventoParaRelatorio(tipoRelatorio);
    }
}