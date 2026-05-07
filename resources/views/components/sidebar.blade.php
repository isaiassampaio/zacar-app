<nav class="h-screen w-64 bg-[#1A1A1A] text-white flex flex-col">
    {{-- Topo / Logo --}}
    <div class="px-4 py-5 border-b border-white/10">
        <p class="text-lg font-semibold tracking-wide">Zacar</p>
        <p class="text-xs text-white/60">Painel</p>
    </div>

    {{-- Menu --}}
    <div class="flex-1 px-3 py-4">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('app') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 hover:text-white transition">
                    <span class="shrink-0">
                        <x-icons.home   />
                    </span>
                    <span>Início</span>
                </a>
            </li>

            <li>
                <a href="{{ route('cars.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 hover:text-white transition">
                    <span class="shrink-0">
                        <x-icons.car/>
                    </span>
                    <span>Estoque</span>
                </a>
            </li>

            <li>
                <a href="{{ route('sales.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 hover:text-white transition">
                    <span class="shrink-0">
                        <x-icons.tag/>
                    </span>
                    <span>Vendas</span>
                </a>
            </li>

            <li>
                <a href="{{ route('consigneds.create') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 hover:text-white transition">
                    <span class="shrink-0">
                        <x-icons.car-profile/>
                    </span>
                    <span>Consignação</span>
                </a>
            </li>

        </ul>
    </div>

    {{-- Rodapé (usuário + logout) --}}
    @auth
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/60 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>

                <form action="{{ route('auth.logout') }}" method="post" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold hover:bg-red-500 transition">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    @endauth
</nav>