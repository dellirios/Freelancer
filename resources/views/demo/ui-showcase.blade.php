@extends('layouts.app')

@section('title', 'Showcase de Componentes UI')

@section('content')
<div class="min-h-screen bg-background dark:bg-background transition-colors duration-300">
    <!-- Header com Toggle de Modo Escuro -->
    <header class="bg-card dark:bg-card border-b border-soft dark:border-soft shadow-soft-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold text-primary dark:text-primary">Sistema de Gestão de Eventos</h1>
                    <span class="text-sm text-secondary dark:text-secondary bg-primary-accent/10 px-2 py-1 rounded-full">UI Showcase</span>
                </div>
                
                <!-- Toggle de Modo Escuro -->
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-secondary dark:text-secondary">Modo Escuro</span>
                    <button 
                        data-dark-toggle 
                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary-accent focus:ring-offset-2 toggle-bg bg-neutral-200 dark:bg-primary-accent"
                        role="switch"
                        aria-label="Alternar modo escuro"
                    >
                        <span class="toggle-switch inline-block h-4 w-4 transform rounded-full bg-white transition translate-x-0 dark:translate-x-4 dark:bg-primary-accent"></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Navegação por Módulos -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold text-primary dark:text-primary mb-8">Módulos do Sistema</h2>
            
            <!-- Grid de Módulos -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card Módulo Coquetéis -->
                <div class="module-card bg-card dark:bg-card rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 p-6 cursor-pointer group">
                    <div class="flex items-center justify-center w-12 h-12 bg-primary-accent/10 rounded-lg mb-4 group-hover:bg-primary-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-primary-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary dark:text-primary mb-2">Coquetéis</h3>
                    <p class="text-secondary dark:text-secondary text-sm">Gerenciar receitas e ingredientes</p>
                </div>

                <!-- Card Módulo Eventos -->
                <div class="module-card bg-card dark:bg-card rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 p-6 cursor-pointer group">
                    <div class="flex items-center justify-center w-12 h-12 bg-primary-accent/10 rounded-lg mb-4 group-hover:bg-primary-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-primary-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary dark:text-primary mb-2">Eventos</h3>
                    <p class="text-secondary dark:text-secondary text-sm">Organizar e agendar eventos</p>
                </div>

                <!-- Card Módulo Estoque -->
                <div class="module-card bg-card dark:bg-card rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 p-6 cursor-pointer group">
                    <div class="flex items-center justify-center w-12 h-12 bg-primary-accent/10 rounded-lg mb-4 group-hover:bg-primary-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-primary-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary dark:text-primary mb-2">Estoque</h3>
                    <p class="text-secondary dark:text-secondary text-sm">Controlar inventário</p>
                </div>

                <!-- Card Módulo Relatórios -->
                <div class="module-card bg-card dark:bg-card rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 p-6 cursor-pointer group">
                    <div class="flex items-center justify-center w-12 h-12 bg-primary-accent/10 rounded-lg mb-4 group-hover:bg-primary-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-primary-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary dark:text-primary mb-2">Relatórios</h3>
                    <p class="text-secondary dark:text-secondary text-secondary text-sm">Análises e métricas</p>
                </div>
            </div>
        </section>

        <!-- Cards de Estatísticas -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-primary dark:text-primary mb-6">Estatísticas do Sistema</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card Estatística 1 -->
                <div class="stats-card bg-card dark:bg-card rounded-lg shadow-soft-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-secondary dark:text-secondary text-sm font-medium">Total de Eventos</p>
                            <p class="text-3xl font-bold text-primary dark:text-primary">247</p>
                            <p class="text-green-600 text-sm font-medium">+12% este mês</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Estatística 2 -->
                <div class="stats-card bg-card dark:bg-card rounded-lg shadow-soft-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-secondary dark:text-secondary text-sm font-medium">Coquetéis Cadastrados</p>
                            <p class="text-3xl font-bold text-primary dark:text-primary">89</p>
                            <p class="text-blue-600 text-sm font-medium">+5 novos</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Estatística 3 -->
                <div class="stats-card bg-card dark:bg-card rounded-lg shadow-soft-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-secondary dark:text-secondary text-sm font-medium">Itens em Estoque</p>
                            <p class="text-3xl font-bold text-primary dark:text-primary">1,234</p>
                            <p class="text-yellow-600 text-sm font-medium">15 em baixa</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Estatística 4 -->
                <div class="stats-card bg-card dark:bg-card rounded-lg shadow-soft-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-secondary dark:text-secondary text-sm font-medium">Receita Mensal</p>
                            <p class="text-3xl font-bold text-primary dark:text-primary">R$ 45.2k</p>
                            <p class="text-green-600 text-sm font-medium">+8% vs mês anterior</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Exemplo de Tabela -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-primary dark:text-primary mb-6">Lista de Coquetéis</h2>
            
            <div class="bg-card dark:bg-card rounded-lg shadow-soft-md overflow-hidden">
                <!-- Cabeçalho da Tabela -->
                <div class="px-6 py-4 border-b border-soft dark:border-soft">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-primary dark:text-primary">Coquetéis Cadastrados</h3>
                        <div class="flex space-x-3">
                            <button class="btn-secondary px-4 py-2 text-sm font-medium text-secondary dark:text-secondary bg-transparent border border-soft dark:border-soft rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                Filtrar
                            </button>
                            <button class="btn-primary px-4 py-2 text-sm font-medium text-white bg-primary-accent rounded-lg hover:bg-primary-accent/90 transition-colors">
                                Novo Coquetel
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabela Responsiva -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-50 dark:bg-neutral-800/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-secondary dark:text-secondary uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-secondary dark:text-secondary uppercase tracking-wider">Categoria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-secondary dark:text-secondary uppercase tracking-wider">Ingredientes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-secondary dark:text-secondary uppercase tracking-wider">Custo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-secondary dark:text-secondary uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-secondary dark:text-secondary uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-soft dark:divide-soft">
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-primary dark:text-primary">Mojito Clássico</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-secondary dark:text-secondary">Refrescante</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-secondary dark:text-secondary">5 ingredientes</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-primary dark:text-primary">R$ 12,50</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                        Ativo
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                            Editar
                                        </button>
                                        <button class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Excluir
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-primary dark:text-primary">Caipirinha Premium</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-secondary dark:text-secondary">Nacional</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-secondary dark:text-secondary">3 ingredientes</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-primary dark:text-primary">R$ 15,00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                        Ativo
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                            Editar
                                        </button>
                                        <button class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Excluir
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Exemplo de Formulário -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-primary dark:text-primary mb-6">Cadastro de Novo Coquetel</h2>
            
            <div class="bg-card dark:bg-card rounded-lg shadow-soft-md p-6">
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nome do Coquetel -->
                        <div>
                            <label for="nome" class="block text-sm font-medium text-primary dark:text-primary mb-2">
                                Nome do Coquetel
                            </label>
                            <input 
                                type="text" 
                                id="nome" 
                                name="nome" 
                                class="w-full px-3 py-2 border border-soft dark:border-soft rounded-lg bg-background dark:bg-background text-primary dark:text-primary placeholder-secondary dark:placeholder-secondary focus:outline-none focus:ring-2 focus:ring-primary-accent focus:border-transparent transition-colors"
                                placeholder="Ex: Mojito Clássico"
                            >
                        </div>

                        <!-- Categoria -->
                        <div>
                            <label for="categoria" class="block text-sm font-medium text-primary dark:text-primary mb-2">
                                Categoria
                            </label>
                            <select 
                                id="categoria" 
                                name="categoria" 
                                class="w-full px-3 py-2 border border-soft dark:border-soft rounded-lg bg-background dark:bg-background text-primary dark:text-primary focus:outline-none focus:ring-2 focus:ring-primary-accent focus:border-transparent transition-colors"
                            >
                                <option value="">Selecione uma categoria</option>
                                <option value="refrescante">Refrescante</option>
                                <option value="nacional">Nacional</option>
                                <option value="internacional">Internacional</option>
                                <option value="premium">Premium</option>
                            </select>
                        </div>
                    </div>

                    <!-- Descrição -->
                    <div>
                        <label for="descricao" class="block text-sm font-medium text-primary dark:text-primary mb-2">
                            Descrição
                        </label>
                        <textarea 
                            id="descricao" 
                            name="descricao" 
                            rows="3" 
                            class="w-full px-3 py-2 border border-soft dark:border-soft rounded-lg bg-background dark:bg-background text-primary dark:text-primary placeholder-secondary dark:placeholder-secondary focus:outline-none focus:ring-2 focus:ring-primary-accent focus:border-transparent transition-colors resize-none"
                            placeholder="Descreva o coquetel, seus sabores e características..."
                        ></textarea>
                    </div>

                    <!-- Preço e Tempo de Preparo -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="preco" class="block text-sm font-medium text-primary dark:text-primary mb-2">
                                Preço (R$)
                            </label>
                            <input 
                                type="number" 
                                id="preco" 
                                name="preco" 
                                step="0.01" 
                                class="w-full px-3 py-2 border border-soft dark:border-soft rounded-lg bg-background dark:bg-background text-primary dark:text-primary placeholder-secondary dark:placeholder-secondary focus:outline-none focus:ring-2 focus:ring-primary-accent focus:border-transparent transition-colors"
                                placeholder="0,00"
                            >
                        </div>

                        <div>
                            <label for="tempo" class="block text-sm font-medium text-primary dark:text-primary mb-2">
                                Tempo de Preparo (min)
                            </label>
                            <input 
                                type="number" 
                                id="tempo" 
                                name="tempo" 
                                class="w-full px-3 py-2 border border-soft dark:border-soft rounded-lg bg-background dark:bg-background text-primary dark:text-primary placeholder-secondary dark:placeholder-secondary focus:outline-none focus:ring-2 focus:ring-primary-accent focus:border-transparent transition-colors"
                                placeholder="5"
                            >
                        </div>
                    </div>

                    <!-- Checkbox de Status -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="ativo" 
                            name="ativo" 
                            class="h-4 w-4 text-primary-accent border-soft dark:border-soft rounded focus:ring-primary-accent focus:ring-2"
                            checked
                        >
                        <label for="ativo" class="ml-2 text-sm text-primary dark:text-primary">
                            Coquetel ativo no cardápio
                        </label>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-soft dark:border-soft">
                        <button 
                            type="button" 
                            class="px-6 py-2 text-sm font-medium text-secondary dark:text-secondary bg-transparent border border-soft dark:border-soft rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Cancelar
                        </button>
                        <button 
                            type="submit" 
                            class="px-6 py-2 text-sm font-medium text-white bg-primary-accent rounded-lg hover:bg-primary-accent/90 focus:outline-none focus:ring-2 focus:ring-primary-accent focus:ring-offset-2 transition-colors"
                        >
                            Salvar Coquetel
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Exemplo de Botões -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-primary dark:text-primary mb-6">Exemplos de Botões</h2>
            
            <div class="bg-card dark:bg-card rounded-lg shadow-soft-md p-6">
                <div class="space-y-6">
                    <!-- Botões Primários -->
                    <div>
                        <h3 class="text-lg font-semibold text-primary dark:text-primary mb-4">Botões Primários</h3>
                        <div class="flex flex-wrap gap-4">
                            <button class="px-6 py-2 text-sm font-medium text-white bg-primary-accent rounded-lg hover:bg-primary-accent/90 transition-colors">
                                Salvar
                            </button>
                            <button class="px-6 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                                Confirmar
                            </button>
                            <button class="px-6 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                                Excluir
                            </button>
                        </div>
                    </div>

                    <!-- Botões Secundários -->
                    <div>
                        <h3 class="text-lg font-semibold text-primary dark:text-primary mb-4">Botões Secundários</h3>
                        <div class="flex flex-wrap gap-4">
                            <button class="px-6 py-2 text-sm font-medium text-secondary dark:text-secondary bg-transparent border border-soft dark:border-soft rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                Cancelar
                            </button>
                            <button class="px-6 py-2 text-sm font-medium text-primary-accent bg-transparent border border-primary-accent rounded-lg hover:bg-primary-accent hover:text-white transition-colors">
                                Editar
                            </button>
                        </div>
                    </div>

                    <!-- Botões com Ícones -->
                    <div>
                        <h3 class="text-lg font-semibold text-primary dark:text-primary mb-4">Botões com Ícones</h3>
                        <div class="flex flex-wrap gap-4">
                            <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-primary-accent rounded-lg hover:bg-primary-accent/90 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Adicionar
                            </button>
                            <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-secondary dark:text-secondary bg-transparent border border-soft dark:border-soft rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                                Filtrar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Script do Dark Mode -->
<script src="{{ asset('js/dark-mode.js') }}"></script>
@endsection