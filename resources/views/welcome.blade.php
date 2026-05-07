<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            red: '#D32F2F', // Vermelho Concessionária
                            dark: '#212121', // Cinza Asfalto
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Animação suave para a troca de formulários */
        .fade-in {
            animation: fadeIn 0.4s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-5xl h-auto md:h-[650px] rounded-xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <div class="hidden md:flex flex-1 relative bg-brand-dark flex-col justify-center p-12 text-white">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" 
                     alt="Carro de luxo" 
                     class="w-full h-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-dark/90 to-brand-red/30"></div>
            </div>

            <div class="relative z-10">
                <div class="inline-block border-l-4 border-brand-red pl-3 mb-6">
                    <span class="uppercase tracking-widest font-bold text-sm">Zacar App</span>
                </div>
                <h1 class="text-4xl font-bold leading-tight mb-4">Tenha o controle de tudo</h1>
                <p class="text-gray-300 text-lg leading-relaxed max-w-sm">
                    Gestão de estoque e financeiro em uma única plataforma feita para quem entende de carros.
                </p>
            </div>
        </div>

        <div class="flex-1 bg-white p-8 md:p-12 flex flex-col relative">
            
            <input type="radio" name="auth" id="tab-login" class="peer/login hidden" checked>
            <input type="radio" name="auth" id="tab-register" class="peer/register hidden">

            <nav class="flex border-b border-gray-200 mb-8">
                <label for="tab-login" 
                       class="flex-1 text-center py-4 cursor-pointer font-semibold text-gray-400 uppercase text-sm tracking-wide transition-colors border-b-2 border-transparent hover:text-gray-600
                              peer-checked/login:text-brand-red peer-checked/login:border-brand-red">
                    Entrar
                </label>
                <label for="tab-register" 
                       class="flex-1 text-center py-4 cursor-pointer font-semibold text-gray-400 uppercase text-sm tracking-wide transition-colors border-b-2 border-transparent hover:text-gray-600
                              peer-checked/register:text-brand-red peer-checked/register:border-brand-red">
                    Criar Conta
                </label>
            </nav>

            <div class="hidden peer-checked/login:block fade-in w-full max-w-sm mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Bem-vindo de volta</h2>
                
                <form class="space-y-5" action="{{ route('auth.login') }}" method="POST">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">E-mail</label>
                        <input type="email" placeholder="seu@email.com.br" 
                               class="w-full px-4 py-3 rounded border border-gray-300 text-gray-800 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all"
                               name="email"
                               id="email">
                        @error('email')
                            <p class="text-red-500 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-semibold text-gray-700">Senha</label>
                        </div>
                        <input type="password" placeholder="••••••••" 
                               class="w-full px-4 py-3 rounded border border-gray-300 text-gray-800 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all"
                               id="password" name="password">

                        @error('password')
                            <p class="text-red-500 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button class="w-full bg-brand-red text-white font-bold py-3.5 rounded hover:bg-red-800 transition duration-300 uppercase tracking-wide shadow-lg shadow-red-700/20" type="submit">
                        Acessar Sistema
                    </button>
                </form>
            </div>

            <div class="hidden peer-checked/register:block fade-in w-full max-w-sm mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Comece agora</h2>
                
                <form class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nome Completo</label>
                        <input type="text" placeholder="João Silva" 
                               class="w-full px-4 py-3 rounded border border-gray-300 text-gray-800 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nome da Concessionária</label>
                        <input type="text" placeholder="Silva Motors" 
                               class="w-full px-4 py-3 rounded border border-gray-300 text-gray-800 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">E-mail Corporativo</label>
                        <input type="email" placeholder="seu@email.com.br" 
                               class="w-full px-4 py-3 rounded border border-gray-300 text-gray-800 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Criar Senha</label>
                        <input type="password" placeholder="Mínimo 8 caracteres" 
                               class="w-full px-4 py-3 rounded border border-gray-300 text-gray-800 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all">
                    </div>

                    <button class="w-full bg-brand-dark text-white font-bold py-3.5 rounded hover:bg-gray-900 transition duration-300 uppercase tracking-wide mt-2">
                        Criar Conta Grátis
                    </button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>