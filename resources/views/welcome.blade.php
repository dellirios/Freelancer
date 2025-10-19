<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DRINK IT | Coquetelaria de Luxo para Eventos e Consultoria</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Swiper.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Estilos customizados para as setas e paginação do Swiper */
        .swiper-button-next,
        .swiper-button-prev {
            color: #4a3f3a;
        }
        .swiper-pagination-bullet-active {
            background-color: #e69886;
        }
    </style>
</head>

<body class="font-sans antialiased bg-[#fdfbf9] text-[#4a3f3a]">

    <!-- CABEÇALHO E NAVEGAÇÃO -->
    <header class="sticky top-0 z-50 bg-[#fdfbf9]/80 backdrop-blur-lg border-b border-gray-200">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" title="Página Inicial">
                <img src="{{ asset('logo.png') }}" alt="Logo Drink It" class="h-14 w-auto">
            </a>
            <nav class="hidden md:flex items-center space-x-8 text-lg">
                <a href="#sobre" class="hover:text-[#e69886] transition-colors">Sobre Nós</a>
                <a href="#cardapio" class="hover:text-[#e69886] transition-colors">Cardápio</a>
                <a href="#consultoria" class="hover:text-[#e69886] transition-colors">Consultoria</a>
                <a href="#engarrafados" class="hover:text-[#e69886] transition-colors">Experiência</a>
                <a href="#galeria" class="hover:text-[#e69886] transition-colors">Galeria</a>
                <a href="#contato-section" class="hover:text-[#e69886] transition-colors">Contato</a>
            </nav>
            <div class="hidden md:flex items-center space-x-6 text-lg">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-[#4a3f3a] text-white px-6 py-2 rounded-full hover:bg-[#e69886] transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-[#e69886] transition-colors">Login</a>
                        <a href="https://wa.me/5548991477578?text=Olá! Vim pelo site e gostaria de mais informações." class="bg-[#4a3f3a] text-white px-6 py-2 rounded-full hover:bg-[#e69886] transition-colors">Solicitar Orçamento</a>
                    @endauth
                @endif
            </div>
            <button id="mobile-menu-button" class="md:hidden text-2xl">☰</button> <!-- Botão para Menu Mobile -->
        </div>
        
        <!-- Menu Mobile -->
        <div id="mobile-menu" class="md:hidden bg-white shadow-lg absolute top-full left-0 right-0 z-50 transform -translate-y-full opacity-0 transition-all duration-300 ease-in-out">
            <nav class="flex flex-col py-4">
                <a href="#sobre" class="px-6 py-3 text-lg hover:bg-gray-50 hover:text-[#e69886] transition-colors">Sobre Nós</a>
                <a href="#cardapio" class="px-6 py-3 text-lg hover:bg-gray-50 hover:text-[#e69886] transition-colors">Cardápio</a>
                <a href="#consultoria" class="px-6 py-3 text-lg hover:bg-gray-50 hover:text-[#e69886] transition-colors">Consultoria</a>
                <a href="#engarrafados" class="px-6 py-3 text-lg hover:bg-gray-50 hover:text-[#e69886] transition-colors">Experiência</a>
                <a href="#galeria" class="px-6 py-3 text-lg hover:bg-gray-50 hover:text-[#e69886] transition-colors">Galeria</a>
                <a href="#contato-section" class="px-6 py-3 text-lg hover:bg-gray-50 hover:text-[#e69886] transition-colors">Contato</a>
                <div class="px-6 py-3 border-t border-gray-200">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block bg-[#4a3f3a] text-white px-4 py-2 rounded-full hover:bg-[#e69886] transition-colors text-center">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block mb-2 text-center hover:text-[#e69886] transition-colors">Login</a>
                            <a href="#contato-section" class="block bg-[#4a3f3a] text-white px-4 py-2 rounded-full hover:bg-[#e69886] transition-colors text-center">Solicitar Orçamento</a>
                        @endauth
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <main>
        <!-- SEÇÃO HERO -->
        <section id="hero-section" class="relative min-h-screen flex items-center bg-gray-100 bg-cover bg-center transition-all duration-1000">
            <!-- Overlay com transparência para garantir legibilidade do texto -->
            <div class="absolute inset-0 bg-white/80"></div>
            <div class="relative container mx-auto px-6 text-center z-10">
                <h1 class="text-4xl md:text-7xl font-bold leading-tight mb-4">
                    Muito mais que drinks.<br> <span class="text-[#e69886]">Uma experiência.</span>
                </h1>
                <p class="text-xl md:text-2xl max-w-3xl mx-auto text-gray-600 mb-8">
                    Levamos até você o glamour da coquetelaria clássica e contemporânea com um serviço de qualidade e sofisticação.
                </p>
                <a href="#contato-section" class="bg-[#e69886] text-white px-10 py-4 rounded-full text-xl font-semibold hover:bg-[#4a3f3a] transition-colors">
                    Fale Conosco
                </a>
            </div>
        </section>

        <!-- SEÇÃO SOBRE NÓS / PABLO LAVALL -->
        <section id="sobre" class="py-20 md:py-32 overflow-hidden">
            <div class="container mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
                <div class="space-y-6">
                    <h2 class="text-3xl md:text-4xl font-bold">A Paixão que Virou Referência</h2>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        A DRINK IT surgiu de uma necessidade de mercado e da paixão pela arte de beber bem. De um lado, uma lacuna a ser preenchida; de outro, um profissional que não conseguiu ficar longe das coqueteleiras.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Pablo Lavall, com mais de cinco anos de experiência, traz da Austrália seu vasto conhecimento em mixologia. Em Sydney, trabalhou nas melhores casas e encontrou nos drinks sua paixão, o que lhe rendeu o título de um dos seis melhores bartenders da Austrália pela renomada revista CLEO.
                    </p>
                     <p class="text-lg text-gray-600 leading-relaxed">
                        Hoje, a DRINK IT conta com uma equipe completa, preparada para atender os mais diferenciados eventos com o requinte e a eficiência que nossos clientes exigem.
                    </p>
                </div>
                <!-- Galeria de Fotos do Profissional -->
                <div class="swiper professional-swiper h-96 w-full rounded-lg shadow-xl">
                    <div class="swiper-wrapper" id="professional-container">
                        <!-- As imagens serão carregadas dinamicamente via JavaScript -->
                        <div class="swiper-slide">
                            <img src="https://placehold.co/600x800/e2e8f0/4a3f3a?text=Carregando..." alt="Carregando fotos" class="object-cover w-full h-full">
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </section>

        <!-- SEÇÃO CARDÁPIO DE COQUETÉIS -->
        <section id="cardapio" class="py-20 md:py-32 bg-gray-50 overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Nosso Cardápio de Criações</h2>
                    <p class="text-lg text-gray-600">
                        Confira nossa lista de cocktails. Caso não encontre o drink de sua preferência, entre em contato. Teremos prazer em receber a sua sugestão.
                    </p>
                </div>
                <!-- Galeria de Drinks Dinâmica -->
                <div class="swiper drinks-swiper">
                    <div class="swiper-wrapper pb-16" id="cardapio-container">
                        <!-- As imagens do cardápio serão carregadas dinamicamente via JavaScript -->
                    </div>
                    <!-- Paginação -->
                    <div class="swiper-pagination"></div>
                </div>
                <!-- Setas de Navegação -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>

        <!-- SEÇÃO CONSULTORIA -->
        <section id="consultoria" class="bg-white py-20 md:py-32 overflow-hidden">
            <div class="container mx-auto px-6 text-center">
        
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-base font-semibold leading-7 text-primary-500">Nossos Parceiros</h2>
                    <p class="mt-2 text-4xl md:text-5xl font-bold tracking-tight text-gray-900">
                        A Confiança de Grandes Nomes do Mercado
                    </p>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Desde 2014, expandimos nosso conceito para além dos eventos. Através do mixologista Pablo Lavall, prestamos um serviço de consultoria com qualidade e sofisticação, criando um diferencial competitivo para estabelecimentos em todo o Brasil.
                    </p>
                </div>

                <div class="swiper clients-swiper mt-16" id="parceiros-swiper">
                    <div class="swiper-wrapper items-center" id="parceiros-container">
                        <!-- Os logos dos parceiros serão carregados dinamicamente via JavaScript -->
                    </div>
                    <!-- Indicadores de navegação -->
                    <div class="swiper-pagination mt-8"></div>
                </div>
            </div>
        </section>

        <!-- SEÇÃO PRODUTOS ENGARRAFADOS -->
        <section id="engarrafados" class="py-20 md:py-32 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Leve a Experiência DRINK IT</h2>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        A qualidade e o sabor dos nossos coquetéis, agora disponíveis para você desfrutar onde quiser. Conheça nossa linha de drinks engarrafados.
                    </p>
                </div>
                
                <!-- Grid de Drinks Dinâmico -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="drinks-container">
                    @forelse($drinks as $drink)
                        <div class="drink-card bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 opacity-0 transform translate-y-8">
                            <div class="relative">
                                @if($drink->imagem_path)
                                    <img src="{{ $drink->imagem_url }}" alt="{{ $drink->nome }}" class="w-full h-64 object-cover">
                                @else
                                    <div class="w-full h-64 bg-gradient-to-br from-[#e69886] to-[#4a3f3a] flex items-center justify-center">
                                        <span class="text-white text-xl font-semibold">{{ $drink->nome }}</span>
                                    </div>
                                @endif
                                
                                @if($drink->destaque)
                                    <div class="absolute top-4 right-4 bg-[#e69886] text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        Destaque
                                    </div>
                                @endif
                            </div>
                            
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $drink->nome }}</h3>
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ $drink->descricao }}</p>
                                
                                @if($drink->preco)
                                    <div class="flex items-center justify-between">
                                        <span class="text-2xl font-bold text-[#4a3f3a]">{{ $drink->preco_formatado }}</span>
                                        <a href="https://wa.me/5548991477578?text=Olá! Gostaria de saber mais sobre o produto: *{{ $drink->nome }}* - {{ $drink->descricao }}" 
                                           target="_blank" 
                                           class="bg-[#e69886] text-white px-4 py-2 rounded-full hover:bg-[#4a3f3a] transition-colors inline-block">
                                            Saiba Mais
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <div class="bg-gray-100 rounded-lg p-8">
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">Em Breve</h3>
                                <p class="text-gray-600">Nossa linha de drinks engarrafados estará disponível em breve. Fique atento!</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SEÇÃO GALERIA DE FOTOS -->
        <section id="galeria" class="py-20 md:py-32 overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Nossa Galeria</h2>
                    <p class="text-lg text-gray-600">
                        Confira alguns momentos especiais e nossos trabalhos em ação.
                    </p>
                </div>

                <!-- Galeria Dinâmica -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="galeria-container">
                    <!-- As imagens serão carregadas dinamicamente via JavaScript -->
                </div>

                <!-- Botões de Categoria -->
                <div class="flex justify-center mt-12 space-x-4 flex-wrap gap-2">
                    <button class="categoria-btn active bg-[#e69886] text-white px-6 py-2 rounded-full hover:bg-[#4a3f3a] transition-colors" data-categoria="eventos">
                        Eventos
                    </button>
                    <button class="categoria-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-[#e69886] hover:text-white transition-colors" data-categoria="cardapio">
                        Cardápio
                    </button>
                    <button class="categoria-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-[#e69886] hover:text-white transition-colors" data-categoria="consultoria">
                        Consultoria
                    </button>
                    <button class="categoria-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-[#e69886] hover:text-white transition-colors" data-categoria="todas">
                        Todas
                    </button>
                </div>
            </div>
        </section>

        <!-- SEÇÃO CONTATO / CTA FINAL -->
        <section id="contato-section" class="relative py-20 md:py-32 bg-cover bg-center bg-gray-800 text-white transition-all duration-1000">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative container mx-auto px-6 text-center z-10">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Vamos Celebrar Juntos?</h2>
                <p class="text-lg max-w-2xl mx-auto mb-8">
                    Seja para um evento memorável ou para elevar o nível do seu estabelecimento, nossa equipe está pronta para criar uma proposta personalizada para você.
                </p>
                <a href="mailto:contato@drinkitfln.com.br" class="bg-[#e69886] text-white px-10 py-4 rounded-full text-xl font-semibold hover:bg-white hover:text-[#e69886] transition-colors">
                    Solicite seu Orçamento
                </a>
            </div>
        </section>
    </main>

    <!-- RODAPÉ -->
    <footer class="bg-[#4a3f3a] text-gray-300">
        <div class="container mx-auto px-6 py-12 text-center">
            <img src="https://www.drinkitfln.com.br/images/main-logo-light.png" alt="Logo Drink It" class="h-16 w-auto mx-auto mb-6">
            <p class="mb-2">FLORIANÓPOLIS, SC - Brasil</p>
            <p class="mb-2">
                <a href="https://wa.me/5548991477578?text=Olá! Vim pelo site e gostaria de mais informações." target="_blank" class="hover:text-white">(48) 99147.7578</a> | <a href="mailto:contato@drinkitfln.com.br" class="hover:text-white">contato@drinkitfln.com.br</a>
            </p>
            <p class="text-sm text-gray-400 mt-8">
                &copy; {{ date('Y') }} DRINK IT. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <!-- Swiper.js JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    
    <!-- GSAP Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- Inicialização dos Swipers -->
    <script>
        // Slider da seção "Sobre Nós" (Fotos do Profissional)
        const professionalSwiper = new Swiper('.professional-swiper', {
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            loop: false, // Desabilitado para evitar warnings quando há poucos slides
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });

        // Slider do Cardápio de Drinks (inicialização temporária)
        let drinksSwiper = new Swiper('.drinks-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: false, // Desabilitado inicialmente
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            },
        });

        // Slider de Logos de Clientes
        const clientsSwiper = new Swiper('.clients-swiper', {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: false, // Desabilitado para evitar warnings quando há poucos slides
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                640: {
                    slidesPerView: 3,
                },
                768: {
                    slidesPerView: 4,
                },
                1024: {
                    slidesPerView: 5,
                },
            },
        });

        // Galeria Dinâmica
        let todasGalerias = [];
        let galeriaAtual = [];

        // Carrega galerias da API
        async function carregarGalerias() {
            try {
                const baseUrl = '{{ secure_url('/') }}';
                const response = await fetch(`${baseUrl}/api/galerias`);
                const data = await response.json();
                
                // Verifica se a resposta tem a estrutura esperada
                let galerias = [];
                if (data.success && data.galerias) {
                    galerias = data.galerias;
                } else if (Array.isArray(data)) {
                    galerias = data;
                } else {
                    galerias = [];
                }
                
                if (galerias.length > 0) {
                    console.log('Galerias carregadas:', galerias);
                    todasGalerias = galerias.map(item => ({
                        ...item,
                        imagem_url: `${baseUrl}${item.imagem_path}`
                    }));
                    // Define "eventos" como filtro padrão
                    filtrarPorCategoria('eventos');
                } else {
                    // Fallback com imagens de exemplo se não houver dados
                    console.log('Nenhuma galeria encontrada, usando imagens de exemplo');
                    usarImagensExemplo();
                }
            } catch (error) {
                console.error('Erro ao carregar galerias:', error);
                usarImagensExemplo();
            }
        }

        // Função para usar imagens de exemplo
        function usarImagensExemplo() {
            todasGalerias = [
                {
                    id: 1,
                    titulo: 'Coquetel Especial',
                    descricao: 'Um dos nossos coquetéis mais populares',
                    categoria: 'Cardapio',
                    imagem_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjZTY5ODg2Ii8+Cjx0ZXh0IHg9IjIwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Q29xdWV0ZWwgMTwvdGV4dD4KPHN2Zz4='
                },
                {
                    id: 2,
                    titulo: 'Consultoria em Ação',
                    descricao: 'Momento de consultoria com cliente',
                    categoria: 'Consultoria',
                    imagem_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjNGEzZjNhIi8+Cjx0ZXh0IHg9IjIwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Q29uc3VsdG9yaWEgMTwvdGV4dD4KPHN2Zz4='
                },
                {
                    id: 3,
                    titulo: 'Evento Especial',
                    descricao: 'Evento corporativo de sucesso',
                    categoria: 'Eventos',
                    imagem_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjZTJlOGYwIi8+Cjx0ZXh0IHg9IjIwMCIgeT0iMTUwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IiM0YTNmM2EiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5FdmVudG8gMTwvdGV4dD4KPHN2Zz4='
                }
            ];
            // Define "eventos" como filtro padrão também no fallback
            filtrarPorCategoria('eventos');
        }

        // Renderiza a galeria
        function renderizarGaleria() {
            const container = document.getElementById('galeria-container');
            container.innerHTML = '';

            galeriaAtual.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = 'galeria-item opacity-0 transform translate-y-4 transition-all duration-500';
                
                // Usa a URL da imagem construída no carregamento
                const imagemSrc = item.imagem_url;
                
                div.innerHTML = `
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="relative overflow-hidden">
                            <img src="${imagemSrc}" 
                                 alt="${item.titulo || 'Imagem da galeria'}" 
                                 class="w-full h-64 object-cover hover:scale-105 transition-transform duration-300"
                                 onerror="this.src='https://placehold.co/400x300/e69886/ffffff?text=Imagem+${index + 1}'">
                            <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                                <div class="text-white text-center opacity-0 hover:opacity-100 transition-opacity duration-300">
                                    <h4 class="text-lg font-semibold">${item.titulo || 'Sem título'}</h4>
                                    ${item.descricao ? `<p class="text-sm mt-1">${item.descricao}</p>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(div);

                // Animação de entrada escalonada
                setTimeout(() => {
                    div.classList.remove('opacity-0', 'translate-y-4');
                }, 100 * (index + 1));
            });
        }

        // Filtros de categoria
        function filtrarPorCategoria(categoria) {
            if (categoria === 'todas') {
                galeriaAtual = todasGalerias;
            } else {
                // Converte para minúscula para corresponder ao banco de dados
                const categoriaLower = categoria.toLowerCase();
                galeriaAtual = todasGalerias.filter(item => item.categoria.toLowerCase() === categoriaLower);
            }
            renderizarGaleria();

            // Atualiza botões ativos
            document.querySelectorAll('.categoria-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-[#e69886]', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });

            const btnAtivo = document.querySelector(`[data-categoria="${categoria}"]`);
            btnAtivo.classList.add('active', 'bg-[#e69886]', 'text-white');
            btnAtivo.classList.remove('bg-gray-200', 'text-gray-700');
        }

        // Event listeners para os botões de categoria
        document.querySelectorAll('.categoria-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const categoria = btn.getAttribute('data-categoria');
                filtrarPorCategoria(categoria);
            });
        });

        // Carrega a galeria quando a página carrega
        document.addEventListener('DOMContentLoaded', carregarGalerias);

        /**
         * Carrega e renderiza as imagens do cardápio dinamicamente
         * Busca imagens da categoria 'Cardápio' e as exibe no slider
         */
        async function carregarCardapio() {
            try {
                const baseUrl = '{{ secure_url('/') }}';
                const response = await fetch(`${baseUrl}/api/galerias`);
                const data = await response.json();
                
                // Verifica se a resposta tem a estrutura esperada
                let galerias = [];
                if (data.success && data.galerias) {
                    galerias = data.galerias;
                } else if (Array.isArray(data)) {
                    galerias = data;
                } else {
                    galerias = [];
                }
                
                if (galerias.length > 0) {
                    // Filtra apenas imagens da categoria 'cardapio'
                    const imagensCardapio = galerias.filter(item => item.categoria.toLowerCase() === 'cardapio');
                    
                    const container = document.getElementById('cardapio-container');
                    container.innerHTML = '';
                    
                    if (imagensCardapio.length === 0) {
                        // Fallback caso não haja imagens cadastradas
                        container.innerHTML = `
                            <div class="swiper-slide h-auto">
                                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-full">
                                    <img src="https://placehold.co/600x400/e69886/ffffff?text=Cardápio+em+Breve" alt="Cardápio em breve" class="w-full h-48 object-cover">
                                    <div class="p-6 flex-grow">
                                        <h3 class="text-xl font-semibold mb-2">Cardápio em Breve</h3>
                                        <p class="text-gray-600">Estamos preparando nosso cardápio especial para você. Em breve teremos novidades!</p>
                                    </div>
                                </div>
                            </div>
                        `;
                        return;
                    }
                    
                    // Constrói a URL base do Laravel
                    const baseUrl = '{{ secure_url('/') }}';
                    
                    // Renderiza as imagens do cardápio
                    imagensCardapio.forEach((item, index) => {
                        const slide = document.createElement('div');
                        slide.className = 'swiper-slide h-auto';
                        
                        const imagemUrl = `${baseUrl}${item.imagem_path}`;
                        
                        slide.innerHTML = `
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-full hover:shadow-xl transition-shadow duration-300">
                                <div class="relative overflow-hidden">
                                    <img src="${imagemUrl}" 
                                         alt="${item.titulo || 'Drink do cardápio'}" 
                                         class="w-full h-48 object-cover hover:scale-105 transition-transform duration-300"
                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDYwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI2MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjZTY5ODg2Ii8+Cjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+RHJpbmsgJHtpbmRleCArIDF9PC90ZXh0Pgo8L3N2Zz4='">
                                </div>
                                <div class="p-6 flex-grow">
                                    <h3 class="text-xl font-semibold mb-2 text-[#4a3f3a]">${item.titulo || 'Drink Especial'}</h3>
                                    <p class="text-gray-600 leading-relaxed">${item.descricao || 'Uma criação especial da nossa casa.'}</p>
                                </div>
                            </div>
                        `;
                        
                        container.appendChild(slide);
                    });
                    
                    // Reinicializa o Swiper após carregar as imagens
                    if (window.drinksSwiper) {
                        window.drinksSwiper.destroy(true, true);
                    }
                    
                    // Aguarda um pouco para garantir que o DOM foi atualizado
                    setTimeout(() => {
                        window.drinksSwiper = new Swiper('.drinks-swiper', {
                            slidesPerView: 1,
                            spaceBetween: 20,
                            loop: imagensCardapio.length > 2, // Só ativa loop se tiver mais de 2 slides
                            autoplay: imagensCardapio.length > 1 ? {
                                delay: 4000,
                                disableOnInteraction: false,
                            } : false,
                            pagination: {
                                el: '.swiper-pagination',
                                clickable: true,
                            },
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                            },
                            breakpoints: {
                                640: {
                                    slidesPerView: Math.min(2, imagensCardapio.length),
                                },
                                768: {
                                    slidesPerView: Math.min(3, imagensCardapio.length),
                                },
                                1024: {
                                    slidesPerView: Math.min(4, imagensCardapio.length),
                                }
                            }
                        });
                    }, 100);
                }
            } catch (error) {
                console.error('Erro ao carregar cardápio:', error);
                // Fallback em caso de erro
                const container = document.getElementById('cardapio-container');
                container.innerHTML = `
                    <div class="swiper-slide h-auto">
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-full">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDYwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI2MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjZTY5ODg2Ii8+Cjx0ZXh0IHg9IjMwMCIgeT0iMjAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Q2FyZMOhcGlvIFRlbXBvcmFyaWFtZW50ZSBJbmRpc3BvbsOtdmVsPC90ZXh0Pgo8L3N2Zz4=" alt="Erro no cardápio" class="w-full h-48 object-cover">
                            <div class="p-6 flex-grow">
                                <h3 class="text-xl font-semibold mb-2">Cardápio Temporariamente Indisponível</h3>
                                <p class="text-gray-600">Estamos com problemas técnicos. Tente novamente em alguns minutos.</p>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        /**
         * Carrega e renderiza as imagens de eventos dinamicamente na seção Sobre
         * Busca imagens da categoria 'eventos' e as exibe no slider profissional
         */
        async function carregarFotosEventos() {
            try {
                const baseUrl = '{{ secure_url('/') }}';
                const response = await fetch(`${baseUrl}/api/galerias`);
                const data = await response.json();
                
                // Verifica se a resposta tem a estrutura esperada
                let galerias = [];
                if (data.success && data.galerias) {
                    galerias = data.galerias;
                } else if (Array.isArray(data)) {
                    galerias = data;
                } else {
                    galerias = [];
                }
                
                if (galerias.length > 0) {
                    // Filtra apenas imagens da categoria 'eventos'
                    const imagensEventos = galerias.filter(item => item.categoria.toLowerCase() === 'eventos');
                    
                    const container = document.getElementById('professional-container');
                    container.innerHTML = '';
                    
                    if (imagensEventos.length === 0) {
                        // Fallback caso não haja imagens cadastradas
                        container.innerHTML = `
                            <div class="swiper-slide">
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjgwMCIgdmlld0JveD0iMCAwIDYwMCA4MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI2MDAiIGhlaWdodD0iODAwIiBmaWxsPSIjZTJlOGYwIi8+Cjx0ZXh0IHg9IjMwMCIgeT0iNDAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IiM0YTNmM2EiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5Gb3RvcyBlbSBCcmV2ZTwvdGV4dD4KPC9zdmc+" alt="Fotos em breve" class="object-cover w-full h-full">
                            </div>
                        `;
                        return;
                    }
                    
                    // Constrói a URL base do Laravel
                    const baseUrl = '{{ url('/') }}';
                    
                    // Renderiza as imagens de eventos
                    imagensEventos.forEach((item, index) => {
                        const slide = document.createElement('div');
                        slide.className = 'swiper-slide';
                        
                        const imagemUrl = `${baseUrl}${item.imagem_path}`;
                        
                        slide.innerHTML = `
                            <img src="${imagemUrl}" 
                                 alt="${item.titulo || `Evento ${index + 1}`}" 
                                 class="object-cover w-full h-full hover:scale-105 transition-transform duration-300"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjgwMCIgdmlld0JveD0iMCAwIDYwMCA4MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI2MDAiIGhlaWdodD0iODAwIiBmaWxsPSIjZTJlOGYwIi8+Cjx0ZXh0IHg9IjMwMCIgeT0iNDAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IiM0YTNmM2EiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5FdmVudG8gJHtpbmRleCArIDF9PC90ZXh0Pgo8L3N2Zz4='">
                        `;
                        
                        container.appendChild(slide);
                    });
                    
                    // Reinicializa o Swiper após carregar as imagens
                    if (window.professionalSwiper) {
                        window.professionalSwiper.destroy(true, true);
                    }
                    
                    // Aguarda um pouco para garantir que o DOM foi atualizado
                    setTimeout(() => {
                        window.professionalSwiper = new Swiper('.professional-swiper', {
                            slidesPerView: 1,
                            spaceBetween: 0,
                            loop: imagensEventos.length > 1, // Só ativa loop se tiver mais de 1 slide
                            autoplay: imagensEventos.length > 1 ? {
                                delay: 5000,
                                disableOnInteraction: false,
                            } : false,
                            pagination: {
                                el: '.swiper-pagination',
                                clickable: true,
                            },
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                            },
                            effect: 'fade',
                            fadeEffect: {
                                crossFade: true
                            }
                        });
                    }, 100);
                }
            } catch (error) {
                console.error('Erro ao carregar fotos de eventos:', error);
                // Fallback em caso de erro
                const container = document.getElementById('professional-container');
                container.innerHTML = `
                    <div class="swiper-slide">
                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjgwMCIgdmlld0JveD0iMCAwIDYwMCA4MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI2MDAiIGhlaWdodD0iODAwIiBmaWxsPSIjZTJlOGYwIi8+Cjx0ZXh0IHg9IjMwMCIgeT0iNDAwIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IiM0YTNmM2EiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5Gb3RvcyBUZW1wb3JhcmlhbWVudGUgSW5kaXNwb27DrXZlaXM8L3RleHQ+Cjwvc3ZnPg==" alt="Erro ao carregar fotos" class="object-cover w-full h-full">
                    </div>
                `;
            }
        }

        /**
         * Carrega e rotaciona imagens de fundo dinamicamente nas seções hero e contato
         * Utiliza as imagens da galeria para criar um efeito visual atrativo
         * com alta transparência para preservar a legibilidade do texto
         */
        async function carregarImagensFundo() {
            try {
                // Busca as imagens da galeria para usar como fundo
                const baseUrl = '{{ secure_url('/') }}';
                const response = await fetch(`${baseUrl}/api/galerias`);
                const data = await response.json();
                
                // Verifica se a resposta tem a estrutura esperada
                let galerias = [];
                if (data.success && data.galerias) {
                    galerias = data.galerias;
                } else if (Array.isArray(data)) {
                    galerias = data;
                } else {
                    galerias = [];
                }
                
                if (galerias.length > 0) {
                    const imagens = galerias.map(item => {
                        return `${baseUrl}${item.imagem_path}`;
                    });
                    
                    // Inicia a rotação de imagens nas seções
                    rotacionarImagensFundo(imagens);
                } else {
                    // Fallback com gradientes CSS em vez de imagens externas
                    const gradientesExemplo = [
                        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)'
                    ];
                    rotacionarGradientesFundo(gradientesExemplo);
                }
            } catch (error) {
                console.error('Erro ao carregar imagens de fundo:', error);
                // Fallback com gradientes CSS em caso de erro
                const gradientesExemplo = [
                    'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'
                ];
                rotacionarGradientesFundo(gradientesExemplo);
            }
        }

        /**
         * Rotaciona as imagens de fundo nas seções hero e contato
         * @param {Array} imagens - Array com URLs das imagens
         */
        function rotacionarImagensFundo(imagens) {
            if (!imagens || imagens.length === 0) return;
            
            const heroSection = document.getElementById('hero-section');
            const contatoSection = document.getElementById('contato-section');
            let indiceAtual = 0;
            
            // Define a primeira imagem
            if (heroSection) {
                heroSection.style.backgroundImage = `url('${imagens[0]}')`;
            }
            if (contatoSection) {
                contatoSection.style.backgroundImage = `url('${imagens[0]}')`;
            }
            
            // Rotaciona as imagens a cada 8 segundos
            setInterval(() => {
                indiceAtual = (indiceAtual + 1) % imagens.length;
                const proximaImagem = imagens[indiceAtual];
                
                if (heroSection) {
                    heroSection.style.backgroundImage = `url('${proximaImagem}')`;
                }
                if (contatoSection) {
                    contatoSection.style.backgroundImage = `url('${proximaImagem}')`;
                }
            }, 8000);
        }

        /**
         * Rotaciona gradientes de fundo nas seções hero e contato
         * @param {Array} gradientes - Array com gradientes CSS
         */
        function rotacionarGradientesFundo(gradientes) {
            if (!gradientes || gradientes.length === 0) return;
            
            const heroSection = document.getElementById('hero-section');
            const contatoSection = document.getElementById('contato-section');
            let indiceAtual = 0;
            
            // Define o primeiro gradiente
            if (heroSection) {
                heroSection.style.backgroundImage = gradientes[0];
            }
            if (contatoSection) {
                contatoSection.style.backgroundImage = gradientes[0];
            }
            
            // Rotaciona os gradientes a cada 8 segundos
            setInterval(() => {
                indiceAtual = (indiceAtual + 1) % gradientes.length;
                const proximoGradiente = gradientes[indiceAtual];
                
                if (heroSection) {
                    heroSection.style.backgroundImage = proximoGradiente;
                }
                if (contatoSection) {
                    contatoSection.style.backgroundImage = proximoGradiente;
                }
            }, 8000);
        }

        /**
 * Carrega e renderiza a lista de parceiros de forma assíncrona.
 * Utiliza uma lista estática de parceiros com URLs de logos e fallbacks seguros.
 * Em caso de erro, exibe uma mensagem no console e na interface.
 */
async function carregarParceiros() {
    try {
        // Define a URL base para as imagens dos logos.
        const baseUrl = '{{ url("/") }}';

        // Lista de parceiros ATUALIZADA e CORRIGIDA.
        const parceiros = [
            {
                nome: 'The Roof',
                logo_url: `${baseUrl}/images/parceiros/the-roof.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5UaGUgUm9vZjwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
            {
                nome: 'Boteco Vai Quem Quer',
                logo_url: `${baseUrl}/images/parceiros/boteco-vai-quem-quer.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Cb3RlY28gVmFpIFF1ZW0gUXVlcjwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
           {
                nome: 'Donna Jurerê',
                logo_url: `${baseUrl}/images/parceiros/donna-jurere.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Eb25uYSBKdXJlcsOqPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            },
            {
                nome: 'Boussolé Gastrobar',
                logo_url: `${baseUrl}/images/parceiros/boussole-gastrobar.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Cb3Vzc29sw6kgR2FzdHJvYmFyPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            },
            {
                nome: 'Folks',
                logo_url: `${baseUrl}/images/parceiros/folks.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Gb2xrczwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
            {
                nome: 'Amalfi Ristorante',
                logo_url: `${baseUrl}/images/parceiros/amalfi-ristorante.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5BbWFsZmkgUmlzdG9yYW50ZTwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
            {
                nome: 'Royal Lounge',
                logo_url: `${baseUrl}/images/parceiros/royal-lounge.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Sb3lhbCBMb3VuZ2U8L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'Noma Sushi',
                logo_url: `${baseUrl}/images/parceiros/noma-sushi.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Ob21hIFN1c2hpPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            },
            {
                nome: 'Burger Break',
                logo_url: `${baseUrl}/images/parceiros/burger-break.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5CdXJnZXIgQnJlYWs8L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'Botânico',
                logo_url: `${baseUrl}/images/parceiros/botanico.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Cb3TDom5pY288L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'Dois Bar e Cozinha',
                logo_url: `${baseUrl}/images/parceiros/dois-bar-e-cozinha.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Eb2lzIEJhciBlIENvemluaGE8L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'La Cave',
                logo_url: `${baseUrl}/images/parceiros/la-cave.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5MYCBDYXZlPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            },
            {
                nome: 'Duplex 48',
                logo_url: `${baseUrl}/images/parceiros/duplex-48.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5EdXBsZXggNDg8L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'Warung',
                logo_url: `${baseUrl}/images/parceiros/warung.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5XYXJ1bmc8L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'Restaurante Drummond',
                logo_url: `${baseUrl}/images/parceiros/restaurante-drummond.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5SZXN0YXVyYW50ZSBEcnVtbW9uZDwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
            {
                nome: 'Natuzzi Lounge',
                logo_url: `${baseUrl}/images/parceiros/natuzzi-lounge.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5OYXR1enppIExvdW5nZTwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
            {
                nome: 'Cartagena',
                logo_url: `${baseUrl}/images/parceiros/cartagena.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5DYXJ0YWdlbmE8L3RleHQ+PC9zdmc+',
                categoria: 'Parceiro'
            },
            {
                nome: 'Amaitè / Infinity Blue',
                logo_url: `${baseUrl}/images/parceiros/amaite-infinity-blue.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5BbWFpdMOoIC8gSW5maW5pdHkgQmx1ZTwvdGV4dD48L3N2Zz4=',
                categoria: 'Parceiro'
            },
            {
                nome: 'Sushi Nami',
                logo_url: `${baseUrl}/images/parceiros/sushi-nami.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTYiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5TdXNoaSBOYW1pPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            },
            {
                nome: 'Tom Steak House / Infinity Blue',
                logo_url: `${baseUrl}/images/parceiros/tom-steak-house-infinity-blue.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTEiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Ub20gU3RlYWsgSG91c2UgLyBJbmZpbml0eSBCbHVlPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            },
            {
                nome: 'Costão do Santinho',
                logo_url: `${baseUrl}/images/parceiros/costao-do-santinho.png`,
                fallback_url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjAwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IiMxZjI5MzciLz48dGV4dCB4PSIxMDAiIHk9IjQ1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5Db3N0w6NvIGRvIFNhbnRpbmhvPC90ZXh0Pjwvc3ZnPg==',
                categoria: 'Parceiro'
            }
        ];

        renderizarParceiros(parceiros);
        inicializarSwiperParceiros();
        
    } catch (error) {
        console.error('Erro ao carregar parceiros:', error);
        
        // Em caso de erro, exibe uma mensagem diretamente no container.
        const container = document.getElementById('parceiros-container');
        if (container) {
            container.innerHTML = `<div class="text-gray-400 p-4">Não foi possível carregar os parceiros.</div>`;
        }
    }
}

        /**
         * Renderiza os logos dos parceiros no DOM
         * @param {Array} parceiros - Array com dados dos parceiros
         */
        function renderizarParceiros(parceiros) {
            const container = document.getElementById('parceiros-container');
            if (!container) return;

            container.innerHTML = '';

            parceiros.forEach((parceiro, index) => {
                const slide = document.createElement('div');
                slide.className = 'swiper-slide';
                
                // Define o fallback URL - usa o fallback_url se disponível, senão usa SVG local
                const fallbackUrl = parceiro.fallback_url || `${baseUrl}/images/parceiros/placeholder.svg`;
                
                slide.innerHTML = `
                    <div class="group flex justify-center items-center p-6 rounded-xl bg-gradient-to-br from-white to-gray-50 shadow-lg border border-gray-100 hover:shadow-xl hover:border-primary-200 transition-all duration-500 ease-in-out transform hover:scale-105 hover:-translate-y-2">
                        <img 
                            src="${parceiro.logo_url}" 
                            alt="Logo ${parceiro.nome}" 
                            class="h-16 md:h-20 max-w-full object-contain transition-all duration-500 ease-in-out group-hover:scale-110"
                            loading="lazy"
                            onerror="this.src='${fallbackUrl}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-br from-primary-500/10 to-primary-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-xl"></div>
                    </div>
                `;
                container.appendChild(slide);
            });
        }

        /**
         * Inicializa o Swiper para os parceiros com configurações premium
         */
        function inicializarSwiperParceiros() {
            if (typeof Swiper !== 'undefined') {
                new Swiper('#parceiros-swiper', {
                    slidesPerView: 2,
                    spaceBetween: 20,
                    loop: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    },
                    speed: 800,
                    effect: 'slide',
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                        dynamicBullets: true
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 3,
                            spaceBetween: 25
                        },
                        768: {
                            slidesPerView: 4,
                            spaceBetween: 30
                        },
                        1024: {
                            slidesPerView: 5,
                            spaceBetween: 35
                        },
                        1280: {
                            slidesPerView: 6,
                            spaceBetween: 40
                        }
                    }
                });
            }
        }

        // Carrega o cardápio quando a página carrega
        document.addEventListener('DOMContentLoaded', () => {
            carregarGalerias();
            carregarCardapio();
            carregarFotosEventos();
            carregarImagensFundo();
            carregarParceiros();
            initDrinksAnimations();
        });
    </script>

    <!-- Animações GSAP para Drinks -->
    <script>
        /**
         * Inicializa as animações GSAP para os cards de drinks
         */
        function initDrinksAnimations() {
            // Registra o plugin ScrollTrigger
            gsap.registerPlugin(ScrollTrigger);
            
            // Animação para os cards de drinks
            const drinkCards = document.querySelectorAll('.drink-card');
            
            if (drinkCards.length > 0) {
                // Animação de entrada dos cards
                gsap.fromTo('.drink-card', 
                    {
                        opacity: 0,
                        y: 80,
                        scale: 0.8
                    },
                    {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.8,
                        ease: "power2.out",
                        stagger: 0.2,
                        scrollTrigger: {
                            trigger: "#drinks-container",
                            start: "top 80%",
                            end: "bottom 20%",
                            toggleActions: "play none none reverse"
                        }
                    }
                );

                // Animação de hover para cada card
                drinkCards.forEach(card => {
                    const image = card.querySelector('img, .bg-gradient-to-br');
                    const content = card.querySelector('.p-6');
                    
                    // Efeito hover
                    card.addEventListener('mouseenter', () => {
                        gsap.to(card, {
                            y: -10,
                            scale: 1.02,
                            duration: 0.3,
                            ease: "power2.out"
                        });
                        
                        if (image) {
                            gsap.to(image, {
                                scale: 1.1,
                                duration: 0.3,
                                ease: "power2.out"
                            });
                        }
                    });
                    
                    card.addEventListener('mouseleave', () => {
                        gsap.to(card, {
                            y: 0,
                            scale: 1,
                            duration: 0.3,
                            ease: "power2.out"
                        });
                        
                        if (image) {
                            gsap.to(image, {
                                scale: 1,
                                duration: 0.3,
                                ease: "power2.out"
                            });
                        }
                    });
                });

                // Animação para o título da seção
                gsap.fromTo('#engarrafados h2',
                    {
                        opacity: 0,
                        y: 50
                    },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 1,
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: "#engarrafados",
                            start: "top 85%",
                            toggleActions: "play none none reverse"
                        }
                    }
                );

                // Animação para a descrição da seção
                gsap.fromTo('#engarrafados p',
                    {
                        opacity: 0,
                        y: 30
                    },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        delay: 0.3,
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: "#engarrafados",
                            start: "top 85%",
                            toggleActions: "play none none reverse"
                        }
                    }
                );
            }
        }

        // Controle do Menu Mobile
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            let isMenuOpen = false;

            // Toggle do menu mobile
            mobileMenuButton.addEventListener('click', function() {
                isMenuOpen = !isMenuOpen;
                
                if (isMenuOpen) {
                    // Abrir menu
                    mobileMenu.classList.remove('-translate-y-full', 'opacity-0');
                    mobileMenu.classList.add('translate-y-0', 'opacity-100');
                    mobileMenuButton.innerHTML = '✕';
                } else {
                    // Fechar menu
                    mobileMenu.classList.add('-translate-y-full', 'opacity-0');
                    mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                    mobileMenuButton.innerHTML = '☰';
                }
            });

            // Fechar menu ao clicar em um link
            const mobileMenuLinks = mobileMenu.querySelectorAll('a[href^="#"]');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    isMenuOpen = false;
                    mobileMenu.classList.add('-translate-y-full', 'opacity-0');
                    mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                    mobileMenuButton.innerHTML = '☰';
                });
            });

            // Fechar menu ao clicar fora dele
            document.addEventListener('click', function(event) {
                if (isMenuOpen && !mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                    isMenuOpen = false;
                    mobileMenu.classList.add('-translate-y-full', 'opacity-0');
                    mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                    mobileMenuButton.innerHTML = '☰';
                }
            });

            // Fechar menu ao redimensionar para desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768 && isMenuOpen) {
                    isMenuOpen = false;
                    mobileMenu.classList.add('-translate-y-full', 'opacity-0');
                    mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                    mobileMenuButton.innerHTML = '☰';
                }
            });
        });
    </script>

</body>

</html>