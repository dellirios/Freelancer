<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Senha | Drink it Eventos</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-terracotta-dark {
            background-color: rgb(0, 0, 0);
        }

        .text-terracotta-dark {
            color: #5C4B3D;
        }

        .border-brown-light {
            border-color: #D6C2A9;
        }

        .card-bg {
            background-color: #d6c2a9;
        }

        .input-focus-border:focus {
            border-color: #5C4B3D;
        }
    </style>
</head>

<body class="bg-black font-sans antialiased">
    <div class="flex flex-col items-center justify-center min-h-screen pt-6 sm:pt-0">
        <div class="w-full sm:max-w-md mt-6 px-6 py-12 bg-white shadow-xl overflow-hidden sm:rounded-lg card-bg">

            <div class="flex justify-center mb-8">
                <a href="/">
                    <img src="https://www.drinkitfln.com.br/images/main-logo-light.png" alt="Drink it logo" class="h-32 mx-auto">
                </a>
            </div>

            <div class="mb-4 text-sm text-center text-brown-dark">
                Esqueceu sua senha? Sem problemas. Apenas nos informe seu endereço de e-mail e nós te enviaremos um link para redefini-la.
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <x-input-label for="email" value="Email" class="text-brown-dark" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-400 focus:border-brown-dark input-focus-border" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-6">
                    <x-primary-button class="ms-4 bg-terracotta text-white hover:bg-brown-dark transition duration-200">
                        Enviar Link de Redefinição
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>