<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight font-poppins">
                {{ __('Gerenciar Conteúdo da Landing Page') }}
            </h2>
            <a href="{{ route('configuracoes.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Voltar às Configurações
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Feedback -->
            <div id="alert-container" class="mb-6"></div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Navegação por Abas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                        <button onclick="showTab('logo')" id="tab-logo" class="tab-button active border-primary-500 text-primary-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Logotipo
                        </button>
                        <button onclick="showTab('galeria')" id="tab-galeria" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Galerias
                        </button>
                        <button onclick="showTab('drinks')" id="tab-drinks" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            </svg>
                            Drinks
                        </button>
                        <button onclick="showTab('experiencias')" id="tab-experiencias" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                            </svg>
                            Experiências
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Conteúdo das Abas -->
            
            <!-- Aba Logotipo -->
            <div id="content-logo" class="tab-content">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center mb-6">
                        <div class="bg-primary-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 font-poppins">Gerenciar Logotipo</h3>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Logo Atual -->
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Logo Atual</h4>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center bg-gray-50">
                                @if(file_exists(public_path('logo.png')))
                                    <img src="{{ asset('logo.png') }}" alt="Logo atual" class="max-h-32 mx-auto rounded-lg shadow-sm">
                                @else
                                    <div class="text-gray-400">
                                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-sm">Nenhum logo carregado</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Upload Novo Logo -->
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Atualizar Logo</h4>
                            <form id="logo-form" action="{{ route('configuracoes.logo') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">
                                        Selecionar Arquivo
                                    </label>
                                    <div class="relative">
                                        <input type="file" 
                                               id="logo" 
                                               name="logo" 
                                               accept=".png"
                                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 border border-gray-300 rounded-lg cursor-pointer"
                                               onchange="previewLogo(this)">
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">Apenas PNG até 2MB</p>
                                </div>
                                
                                <!-- Preview do novo logo -->
                                <div id="new-logo-preview" class="hidden">
                                    <div class="border-2 border-dashed border-primary-300 rounded-lg p-4 bg-primary-50">
                                        <img id="new-logo-img" src="" alt="Preview" class="max-h-24 mx-auto rounded">
                                    </div>
                                </div>

                                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    Atualizar Logo
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Especificações -->
                    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h5 class="font-medium text-blue-900 mb-2">Especificações Recomendadas</h5>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Formato: PNG obrigatório</li>
                            <li>• Dimensões: 300x100px ou proporção 3:1</li>
                            <li>• Tamanho máximo: 2MB</li>
                            <li>• Resolução: 300 DPI para melhor qualidade</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Aba Galerias -->
            <div id="content-galeria" class="tab-content hidden">
                <div class="space-y-6">
                    <!-- Galeria Cardápio -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between p-6 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="bg-orange-100 p-3 rounded-full mr-4">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 font-poppins">Galeria do Cardápio</h3>
                            </div>
                            <button onclick="openImageModal('cardapio')" class="bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Adicionar Imagem
                            </button>
                        </div>
                        <div class="p-6">
                            <div id="galeria-cardapio" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @forelse($imagensCardapio ?? [] as $imagem)
                                    <div class="relative group">
                                        <img src="{{ asset($imagem->imagem_path) }}" alt="{{ $imagem->titulo }}" class="w-full h-32 object-cover rounded-lg shadow-sm">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                                            <div class="flex space-x-2">
                                                <button data-image-id="{{ $imagem->id }}" class="edit-image-btn bg-white text-gray-700 p-2 rounded-full hover:bg-gray-100 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button data-image-id="{{ $imagem->id }}" class="delete-image-btn bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full text-center py-12">
                                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-gray-500">Nenhuma imagem adicionada ainda</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Galeria Consultoria -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between p-6 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 font-poppins">Galeria de Consultoria</h3>
                            </div>
                            <button onclick="openImageModal('consultoria')" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Adicionar Imagem
                            </button>
                        </div>
                        <div class="p-6">
                            <div id="galeria-consultoria" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @forelse($imagensConsultoria ?? [] as $imagem)
                                    <div class="relative group">
                                        <img src="{{ asset($imagem->imagem_path) }}" alt="{{ $imagem->titulo }}" class="w-full h-32 object-cover rounded-lg shadow-sm">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                                            <div class="flex space-x-2">
                                                <button data-image-id="{{ $imagem->id }}" class="edit-image-btn bg-white text-gray-700 p-2 rounded-full hover:bg-gray-100 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button data-image-id="{{ $imagem->id }}" class="delete-image-btn bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full text-center py-12">
                                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-gray-500">Nenhuma imagem adicionada ainda</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Galeria Eventos -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between p-6 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="bg-purple-100 p-3 rounded-full mr-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 font-poppins">Galeria de Eventos</h3>
                            </div>
                            <button onclick="openImageModal('eventos')" class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Adicionar Imagem
                            </button>
                        </div>
                        <div class="p-6">
                            <div id="galeria-eventos" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @forelse($imagensEventos ?? [] as $imagem)
                                    <div class="relative group">
                                        <img src="{{ asset($imagem->imagem_path) }}" alt="{{ $imagem->titulo }}" class="w-full h-32 object-cover rounded-lg shadow-sm">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                                            <div class="flex space-x-2">
                                                <button data-image-id="{{ $imagem->id }}" class="edit-image-btn bg-white text-gray-700 p-2 rounded-full hover:bg-gray-100 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button data-image-id="{{ $imagem->id }}" class="delete-image-btn bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full text-center py-12">
                                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-gray-500">Nenhuma imagem adicionada ainda</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aba Drinks -->
            <div id="content-drinks" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-full mr-4">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 font-poppins">Gerenciar Drinks</h3>
                        </div>
                        <button onclick="openDrinkModal()" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Adicionar Drink
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="drinks-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse($drinks ?? [] as $drink)
                                <div class="drink-card border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow" data-drink-id="{{ $drink->id ?? '' }}">
                                    @if(isset($drink->imagem_path) && $drink->imagem_path)
                                        <div class="relative">
                                            <img src="{{ asset($drink->imagem_path) }}" alt="{{ $drink->nome ?? 'Drink' }}" class="w-full h-48 object-cover">
                                            <div class="absolute top-2 right-2 flex space-x-1">
                                                @if(isset($drink->destaque) && $drink->destaque)
                                                    <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">Destaque</span>
                                                @endif
                                                <span class="bg-{{ (isset($drink->ativo) && $drink->ativo) ? 'green' : 'red' }}-500 text-white text-xs px-2 py-1 rounded-full">
                                                    {{ (isset($drink->ativo) && $drink->ativo) ? 'Ativo' : 'Inativo' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="p-4">
                                        <h4 class="font-semibold text-lg text-gray-900 mb-2">{{ $drink->nome ?? 'Nome não informado' }}</h4>
                                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $drink->descricao ?? 'Descrição não disponível' }}</p>
                                        <div class="flex items-center justify-between mb-4">
                                            <span class="text-lg font-bold text-green-600">R$ {{ number_format($drink->preco ?? 0, 2, ',', '.') }}</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="editDrink('{{ $drink->id }}')" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition duration-200 flex items-center justify-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Editar
                                            </button>
                                            <button onclick="toggleDrinkStatus('{{ $drink->id }}')" class="bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                                                </svg>
                                            </button>
                                            <button onclick="deleteDrink('{{ $drink->id }}')" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-12">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-lg">Nenhum drink cadastrado ainda</p>
                                    <p class="text-gray-400 text-sm mt-2">Clique em "Adicionar Drink" para começar</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aba Experiências -->
            <div id="content-experiencias" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-yellow-100 p-3 rounded-full mr-4">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 font-poppins">Gerenciar Experiências</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($experiencias ?? [] as $index => $experiencia)
                                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                    <form class="experiencia-form" data-experiencia-id="{{ $index }}">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-4">
                                            <label for="nome_exp_{{ $index }}" class="block text-sm font-medium text-gray-700 mb-2">Nome da Experiência</label>
                                            <input type="text" 
                                                   id="nome_exp_{{ $index }}" 
                                                   name="nome" 
                                                   value="{{ $experiencia['nome'] ?? '' }}" 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                                                   required>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label for="descricao_exp_{{ $index }}" class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                                            <textarea id="descricao_exp_{{ $index }}" 
                                                      name="descricao" 
                                                      rows="3" 
                                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                                                      required>{{ $experiencia['descricao'] ?? '' }}</textarea>
                                        </div>
                                        
                                        <div class="mb-6">
                                            <label for="preco_exp_{{ $index }}" class="block text-sm font-medium text-gray-700 mb-2">Preço (R$)</label>
                                            <input type="number" 
                                                   id="preco_exp_{{ $index }}" 
                                                   name="preco" 
                                                   value="{{ $experiencia['preco'] ?? '' }}" 
                                                   step="0.01" 
                                                   min="0"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                                                   required>
                                        </div>
                                        
                                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                            Salvar Alterações
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Adicionar/Editar Drink -->
    <div id="drink-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="drink-modal-title">Adicionar Drink</h3>
                    <button onclick="closeDrinkModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="drink-form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="drink-id" name="drink_id">
                    
                    <div class="mb-4">
                        <label for="drink-nome" class="block text-sm font-medium text-gray-700 mb-2">Nome do Drink</label>
                        <input type="text" id="drink-nome" name="nome" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    </div>
                    
                    <div class="mb-4">
                        <label for="drink-descricao" class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                        <textarea id="drink-descricao" name="descricao" rows="3" required 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="drink-preco" class="block text-sm font-medium text-gray-700 mb-2">Preço (R$)</label>
                        <input type="number" id="drink-preco" name="preco" step="0.01" min="0" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    </div>
                    
                    <div class="mb-4">
                        <label for="drink-imagem" class="block text-sm font-medium text-gray-700 mb-2">Imagem</label>
                        <input type="file" id="drink-imagem" name="imagem" accept="image/*" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                        <p class="text-xs text-gray-500 mt-1">Formatos aceitos: JPG, PNG. Tamanho máximo: 5MB</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" id="drink-destaque" name="destaque" value="1" 
                                   class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-700">Destacar na landing page</span>
                        </label>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeDrinkModal()" 
                                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-4 rounded-lg transition duration-200">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Upload de Imagens -->
    <div id="image-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Adicionar Imagem</h3>
                    <button onclick="closeImageModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="image-upload-form" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" id="categoria-input" name="categoria" value="">
                    
                    <div class="mb-4">
                        <label for="titulo" class="block text-sm font-medium text-gray-700 mb-2">Título da Imagem</label>
                        <input type="text" id="titulo" name="titulo" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="imagem" class="block text-sm font-medium text-gray-700 mb-2">Selecionar Imagem</label>
                        <input type="file" id="imagem" name="imagem" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500" required>
                        <p class="mt-1 text-xs text-gray-500">JPG, PNG ou GIF até 5MB</p>
                    </div>
                    
                    <div class="mb-6">
                        <label for="descricao" class="block text-sm font-medium text-gray-700 mb-2">Descrição (opcional)</label>
                        <textarea id="descricao" name="descricao" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeImageModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-200">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-lg transition duration-200">
                            Adicionar Imagem
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Loading -->
    <div id="loading-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary-600"></div>
                <span class="text-gray-700">Processando...</span>
            </div>
        </div>
    </div>

    <script>
        /**
         * Gerenciamento de abas da página
         */
        function showTab(tabName) {
            // Esconder todos os conteúdos
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remover classe active de todos os botões
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'border-primary-500', 'text-primary-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Mostrar conteúdo da aba selecionada
            document.getElementById(`content-${tabName}`).classList.remove('hidden');
            
            // Ativar botão da aba selecionada
            const activeButton = document.getElementById(`tab-${tabName}`);
            activeButton.classList.add('active', 'border-primary-500', 'text-primary-600');
            activeButton.classList.remove('border-transparent', 'text-gray-500');
        }

        /**
         * Preview do logo antes do upload
         */
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('new-logo-img').src = e.target.result;
                    document.getElementById('new-logo-preview').classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        /**
         * Gerenciamento de modais de imagem
         */
        function openImageModal(categoria) {
            document.getElementById('categoria-input').value = categoria;
            document.getElementById('image-modal').classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('image-modal').classList.add('hidden');
            document.getElementById('image-upload-form').reset();
        }

        /**
         * Mostrar modal de loading
         */
        function showLoading() {
            document.getElementById('loading-modal').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loading-modal').classList.add('hidden');
        }

        /**
         * Exibir alertas de feedback
         */
        function showAlert(type, message) {
            const alertTypes = {
                success: 'bg-green-50 border-green-200 text-green-800',
                error: 'bg-red-50 border-red-200 text-red-800',
                warning: 'bg-yellow-50 border-yellow-200 text-yellow-800'
            };

            const icons = {
                success: '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>',
                error: '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>',
                warning: '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>'
            };

            const alertHtml = `
                <div class="mb-6 ${alertTypes[type]} px-4 py-3 rounded-lg flex items-center border">
                    ${icons[type]}
                    ${message}
                </div>
            `;
            
            document.getElementById('alert-container').innerHTML = alertHtml;
            
            // Auto-hide após 5 segundos para alertas de sucesso
            if (type === 'success') {
                setTimeout(() => {
                    document.getElementById('alert-container').innerHTML = '';
                }, 5000);
            }
            
            // Scroll para o topo
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        /**
         * Placeholder para funções de edição e exclusão de imagens
         */
        function editImage(imageId) {
            showAlert('warning', 'Funcionalidade de edição em desenvolvimento');
        }

        function deleteImage(imageId) {
            if (confirm('Tem certeza que deseja excluir esta imagem?')) {
                showLoading();
                
                fetch(`/configuracoes/landing-page/galeria/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAlert('success', data.message);
                        // Recarrega as galerias
                        carregarGalerias();
                    } else {
                        showAlert('error', data.message || 'Erro ao excluir imagem');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Erro de conexão. Tente novamente.');
                    console.error('Erro:', error);
                });
            }
        }

        /**
         * Inicialização da página
         */
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar primeira aba por padrão
            showTab('logo');

            // Event listeners para botões de editar imagem
            document.querySelectorAll('.edit-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.dataset.imageId;
                    editImage(imageId);
                });
            });

            // Event listeners para botões de deletar imagem
            document.querySelectorAll('.delete-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.dataset.imageId;
                    deleteImage(imageId);
                });
            });

            // Submissão do formulário de logo
            document.getElementById('logo-form').addEventListener('submit', function(e) {
                e.preventDefault();
                showLoading();
                
                const formData = new FormData(this);
                
                fetch('{{ route("configuracoes.logo") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAlert('success', data.message);
                        // Atualizar preview do logo se necessário
                        if (data.logo_url) {
                            document.getElementById('current-logo-img').src = data.logo_url;
                        }
                    } else {
                        showAlert('error', data.message || 'Erro ao atualizar logo');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Erro de conexão. Tente novamente.');
                    console.error('Erro:', error);
                });
            });

            // Submissão do formulário de imagem
            document.getElementById('image-upload-form').addEventListener('submit', function(e) {
                e.preventDefault();
                showLoading();
                
                const formData = new FormData(this);
                
                fetch('{{ route("configuracoes.galeria.adicionar") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        closeImageModal();
                        showAlert('success', data.message);
                        // Recarrega as galerias em vez de recarregar a página
                        carregarGalerias();
                    } else {
                        showAlert('error', data.message || 'Erro ao adicionar imagem');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Erro de conexão. Tente novamente.');
                    console.error('Erro:', error);
                });
            });

            // Submissão dos formulários de drinks
            document.querySelectorAll('.drink-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    showLoading();
                    
                    const formData = new FormData(this);
                    const drinkId = this.dataset.drinkId;
                    
                    fetch(`/configuracoes/landing-page/drinks/${drinkId}`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-HTTP-Method-Override': 'PUT'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        if (data.success) {
                            showAlert('success', data.message);
                        } else {
                            showAlert('error', data.message || 'Erro ao atualizar drink');
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        showAlert('error', 'Erro de conexão. Tente novamente.');
                        console.error('Erro:', error);
                    });
                });
            });

            // Submissão dos formulários de experiências
            document.querySelectorAll('.experiencia-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    showLoading();
                    
                    const formData = new FormData(this);
                    const experienciaId = this.dataset.experienciaId;
                    
                    fetch(`/configuracoes/landing-page/experiencias/${experienciaId}`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-HTTP-Method-Override': 'PUT'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        if (data.success) {
                            showAlert('success', data.message);
                        } else {
                            showAlert('error', data.message || 'Erro ao atualizar experiência');
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        showAlert('error', 'Erro de conexão. Tente novamente.');
                        console.error('Erro:', error);
                    });
                });
            });

            // Fechar modal ao clicar fora
            document.getElementById('image-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeImageModal();
                }
            });

            // Fechar modal de drink ao clicar fora
            document.getElementById('drink-modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDrinkModal();
                }
            });

            // Fechar modal com ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeImageModal();
                    closeDrinkModal();
                }
            });
        });

        /**
         * Abre o modal para adicionar um novo drink
         */
        function openDrinkModal() {
            document.getElementById('drink-modal-title').textContent = 'Adicionar Drink';
            document.getElementById('drink-form').reset();
            document.getElementById('drink-id').value = '';
            document.getElementById('drink-modal').classList.remove('hidden');
        }

        /**
         * Abre o modal para editar um drink existente
         * @param {number} id - ID do drink
         * @param {string} nome - Nome do drink
         * @param {string} descricao - Descrição do drink
         * @param {number} preco - Preço do drink
         * @param {boolean} destaque - Se o drink está em destaque
         */
        function editDrink(id, nome, descricao, preco, destaque) {
            document.getElementById('drink-modal-title').textContent = 'Editar Drink';
            document.getElementById('drink-id').value = id;
            document.getElementById('drink-nome').value = nome;
            document.getElementById('drink-descricao').value = descricao;
            document.getElementById('drink-preco').value = preco;
            document.getElementById('drink-destaque').checked = destaque;
            document.getElementById('drink-modal').classList.remove('hidden');
        }

        /**
         * Fecha o modal de drink
         */
        function closeDrinkModal() {
            document.getElementById('drink-modal').classList.add('hidden');
        }

        /**
         * Alterna o status de um drink (ativo/inativo)
         * @param {number} id - ID do drink
         */
        function toggleDrinkStatus(id) {
            if (confirm('Deseja alterar o status deste drink?')) {
                showLoading();
                
                fetch(`/configuracoes/drinks/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAlert('success', data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showAlert('error', data.message || 'Erro ao alterar status');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Erro de conexão. Tente novamente.');
                    console.error('Erro:', error);
                });
            }
        }

        /**
         * Remove um drink
         * @param {number} id - ID do drink
         */
        function removeDrink(id) {
            if (confirm('Tem certeza que deseja remover este drink? Esta ação não pode ser desfeita.')) {
                showLoading();
                
                fetch(`/configuracoes/drinks/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        showAlert('success', data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showAlert('error', data.message || 'Erro ao remover drink');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Erro de conexão. Tente novamente.');
                    console.error('Erro:', error);
                });
            }
        }

        /**
         * Carrega imagens das galerias dinamicamente
         */
        function carregarGalerias() {
            fetch('/api/galerias')
                .then(response => response.json())
                .then(data => {
                    // Verifica se a resposta tem a estrutura esperada
                    let galerias = data;
                    if (data.success && data.galerias) {
                        galerias = data.galerias;
                    }

                    // Agrupa por categoria
                    const cardapio = galerias.filter(item => item.categoria === 'cardapio');
                    const consultoria = galerias.filter(item => item.categoria === 'consultoria');
                    const eventos = galerias.filter(item => item.categoria === 'eventos');

                    // Renderiza cada categoria
                    renderizarGaleria('galeria-cardapio', cardapio);
                    renderizarGaleria('galeria-consultoria', consultoria);
                    renderizarGaleria('galeria-eventos', eventos);
                })
                .catch(error => {
                    console.error('Erro ao carregar galerias:', error);
                });
        }

        function renderizarGaleria(containerId, imagens) {
            const container = document.getElementById(containerId);
            if (!container) return;

            if (imagens.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500">Nenhuma imagem adicionada ainda</p>
                    </div>
                `;
                return;
            }

            const imagensHtml = imagens.map(imagem => `
                <div class="relative group">
                    <img src="${imagem.imagem_path}" alt="${imagem.titulo || ''}" class="w-full h-32 object-cover rounded-lg shadow-sm">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <div class="flex space-x-2">
                            <button data-image-id="${imagem.id}" class="edit-image-btn bg-white text-gray-700 p-2 rounded-full hover:bg-gray-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button data-image-id="${imagem.id}" class="delete-image-btn bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2 rounded-b-lg">
                        <h4 class="text-white text-sm font-medium truncate">${imagem.titulo}</h4>
                        <p class="text-white/80 text-xs truncate">${imagem.descricao}</p>
                    </div>
                </div>
            `).join('');

            container.innerHTML = imagensHtml;

            // Reaplica event listeners para os novos botões
            container.querySelectorAll('.edit-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.dataset.imageId;
                    editImage(imageId);
                });
            });

            container.querySelectorAll('.delete-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const imageId = this.dataset.imageId;
                    deleteImage(imageId);
                });
            });
        }

        // Submissão do formulário de drink
        document.addEventListener('DOMContentLoaded', function() {
            // Carrega as galerias ao inicializar a página
            carregarGalerias();

            document.getElementById('drink-form').addEventListener('submit', function(e) {
                e.preventDefault();
                showLoading();
                
                const formData = new FormData(this);
                const drinkId = document.getElementById('drink-id').value;
                
                let url = '/configuracoes/drinks';
                let method = 'POST';
                
                if (drinkId) {
                    url += `/${drinkId}`;
                    formData.append('_method', 'PUT');
                }
                
                fetch(url, {
                    method: method,
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        closeDrinkModal();
                        showAlert('success', data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showAlert('error', data.message || 'Erro ao salvar drink');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showAlert('error', 'Erro de conexão. Tente novamente.');
                    console.error('Erro:', error);
                });
            });
        });
    </script>
</x-app-layout>
