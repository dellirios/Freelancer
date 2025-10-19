<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DrinkIt - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .dark .glass-effect {
            background: rgba(17, 24, 39, 0.7); /* Um pouco mais escuro e menos transparente no dark mode */
            backdrop-filter: blur(16px);
            border: 1px solid rgba(55, 65, 81, 0.3);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(249, 115, 22, 0.2), 0 10px 10px -5px rgba(249, 115, 22, 0.1);
        }

        /* Oculta elementos para a animação de entrada */
        .animated-item {
            opacity: 0;
            transform: translateY(20px);
        }

    </style>
</head>

<body class="min-h-screen bg-orange-50 dark:bg-gray-900 font-inter antialiased relative overflow-hidden">
    
    <div id="background-shapes" class="absolute inset-0 z-0 overflow-hidden">
        <div class="shape absolute bg-gradient-to-br from-amber-300 to-orange-400 rounded-full opacity-10 dark:opacity-20" style="width: 20rem; height: 20rem; top: 10%; left: 5%;"></div>
        <div class="shape absolute bg-gradient-to-br from-yellow-300 to-amber-300 rounded-full opacity-10 dark:opacity-20" style="width: 15rem; height: 15rem; top: 50%; left: 60%;"></div>
        <div class="shape absolute bg-gradient-to-br from-orange-400 to-red-500 rounded-full opacity-5 dark:opacity-10" style="width: 12rem; height: 12rem; top: 70%; left: 15%;"></div>
    </div>
    
    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <div class="w-full max-w-5xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center glass-effect shadow-2xl rounded-3xl overflow-hidden">
                
                <div class="p-8 sm:p-12">
                    <div class="w-full max-w-md mx-auto">
                        
                        <div class="text-center lg:text-left mb-10">
                            <a href="/" class="inline-block mb-6 animated-item" id="logo-container">
                                <img src="https://www.drinkitfln.com.br/images/main-logo-light.png" 
                                     alt="DrinkIt Logo" 
                                     class="h-14 w-auto transition-transform hover:scale-110 duration-300">
                            </a>
                            <h1 class="animated-item text-3xl font-bold text-gray-800 dark:text-white">
                                Bem-vindo de volta!
                            </h1>
                            <p class="animated-item text-gray-600 dark:text-gray-300 mt-2">
                                Acesse sua conta para continuar.
                            </p>
                        </div>

                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf

                            <div class="animated-item">
                                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                    </div>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com"
                                        class="block w-full pl-10 pr-4 py-3 text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-300">
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div class="animated-item">
                                <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Senha</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                         <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </div>
                                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                                        class="block w-full pl-10 pr-4 py-3 text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-300">
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>
                            
                            <div class="flex items-center justify-between animated-item">
                                <label for="remember_me" class="flex items-center">
                                    <input id="remember_me" type="checkbox" class="h-4 w-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500" name="remember">
                                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Lembrar-me</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-orange-600 hover:underline">
                                        Esqueceu sua senha?
                                    </a>
                                @endif
                            </div>

                            <div class="pt-4 animated-item">
                                <button type="submit" class="btn-gradient w-full flex items-center justify-center py-3 px-4 text-white text-base font-semibold rounded-xl shadow-lg focus:outline-none focus:ring-4 focus:ring-orange-500/50">
                                    Entrar na Conta
                                </button>
                            </div>
                        </form>

                         <div class="text-center pt-8 mt-8 border-t border-gray-200 dark:border-gray-700 lg:hidden">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                © {{ date('Y') }} DrinkIt. Todos os direitos reservados.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:flex items-center justify-center p-8 bg-gradient-to-br from-orange-500 to-red-600 h-full rounded-r-3xl overflow-hidden relative">
                    <div id="visual-panel" class="relative w-full h-full opacity-0">
                         <div class="absolute w-64 h-64 bg-white/10 rounded-full -top-10 -right-20"></div>
                        <div class="absolute w-80 h-80 bg-white/10 rounded-full -bottom-20 -left-20"></div>

                        <div class="relative z-10 text-white text-center flex flex-col justify-center h-full">
                            <div id="drink-icon" class="mb-6 mx-auto">
                                <img src="{{ asset('logo.png') }}" alt="Logo Drink It" class="h-24 w-auto">
                            </div>
                            <h2 id="visual-title" class="text-3xl font-bold leading-tight">
                                A Arte da Mixologia Digital.
                            </h2>
                            <p id="visual-subtitle" class="mt-4 text-lg max-w-sm mx-auto opacity-80">
                                Gerencie suas receitas, eventos e cardápios com a elegância de um cocktail perfeitamente preparado.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // Função para animar as formas no background
            function animateBackgroundShapes() {
                anime({
                    targets: '#background-shapes .shape',
                    translateX: () => anime.random(-50, 50),
                    translateY: () => anime.random(-50, 50),
                    scale: () => anime.random(1, 1.5),
                    rotate: () => anime.random(-360, 360),
                    duration: () => anime.random(20000, 30000),
                    easing: 'easeInOutQuad',
                    direction: 'alternate',
                    loop: true
                });
            }
            
            // Orquestra a animação de entrada da página
            const entranceAnimation = anime.timeline({
                easing: 'easeOutExpo',
                duration: 1000,
            });

            entranceAnimation
                .add({
                    targets: '#visual-panel', // Anima o painel visual da direita
                    opacity: [0, 1],
                    translateX: [100, 0],
                    delay: 200,
                })
                .add({
                    targets: ['#drink-icon', '#visual-title', '#visual-subtitle'], // Anima os itens dentro do painel
                    opacity: [0, 1],
                    translateY: [20, 0],
                    delay: anime.stagger(150),
                }, '-=800') // Inicia 800ms antes do fim da animação anterior
                .add({
                    targets: '.animated-item', // Anima todos os itens do formulário
                    opacity: [0, 1],
                    translateY: [20, 0],
                    delay: anime.stagger(100, {start: 500}),
                }, 0); // Inicia ao mesmo tempo que a timeline (atraso controlado pelo 'delay' do stagger)

            // Inicia as animações
            animateBackgroundShapes();
        });
    </script>
</body>
</html>