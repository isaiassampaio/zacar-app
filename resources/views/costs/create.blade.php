<x-layout>
    <main class="m-6 p-10 bg-white shadow-sm rounded-lg border border-[#E0E0E0]">
        
        <div class="mb-8">
            <h1 class="font-bold text-2xl text-black">Lançamento de Custos</h1>
            <p class="text-sm text-[#696969]">Gerencie as despesas vinculadas aos veículos do estoque.</p>
        </div>
        <hr class="mb-8 text-[#E0E0E0]">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($car)
            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mb-8 flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-[#AD1616]">{{ $car->marca }} {{ $car->modelo }}</h2>
                    <div class="flex gap-4 mt-2 text-sm text-gray-600">
                        <span class="font-semibold bg-gray-200 px-2 py-1 rounded">PLACA: {{ $car->placa }}</span>
                        <span>Ano: {{ $car->ano_mod }}</span>
                        <span>Cor: {{ $car->cor }}</span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0 text-right">
                    <p class="text-xs text-gray-500 uppercase font-bold">Total Gasto</p>
                    <p class="text-2xl font-extrabold text-[#AD1616]">
                        R$ {{ number_format($car->costs->sum('valor'), 2, ',', '.') }}
                    </p>
                </div>
            </div>

            <form action="{{ route('costs.store') }}" method="POST" class="mb-12">
                @csrf
                <input type="hidden" name="car_id" value="{{ $car->id }}">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    
                    <div class="flex flex-col flex-[1.5]">
                        <label for="fornecedor" class="text-sm font-semibold mb-1">Fornecedor / Oficina</label>
                        <input type="text" name="fornecedor" id="fornecedor" placeholder="Ex: Auto Peças Silva" 
                               class="bg-white border border-black rounded p-2 focus:ring-1 focus:ring-[#AD1616] outline-none">
                    </div>

                    <div class="flex flex-col flex-[2]">
                        <label for="descricao" class="text-sm font-semibold mb-1">Descrição do Custo *</label>
                        <input type="text" name="descricao" id="descricao" required placeholder="Ex: Troca de óleo e filtro" 
                               class="bg-white border border-black rounded p-2 focus:ring-1 focus:ring-[#AD1616] outline-none">
                    </div>

                    <div class="flex flex-col flex-[1]">
                        <label for="valor" class="text-sm font-semibold mb-1">Valor (R$) *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500 text-sm">R$</span>
                            <input type="text" name="valor" id="valor" required oninput="currencyMask(this)" placeholder="0,00" 
                                   class="bg-white border border-black rounded p-2 pl-9 w-full text-right font-bold focus:ring-1 focus:ring-[#AD1616] outline-none">
                        </div>
                    </div>

                    <div class="flex flex-col flex-[1]">
                        <label for="data_custo" class="text-sm font-semibold mb-1">Data *</label>
                        <input type="date" name="data_custo" id="data_custo" required value="{{ date('Y-m-d') }}"
                               class="bg-white border border-black rounded p-2 focus:ring-1 focus:ring-[#AD1616] outline-none">
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="bg-black text-white px-6 py-2 rounded font-medium hover:bg-gray-800 transition shadow-md">
                        + Adicionar Custo
                    </button>
                </div>
            </form>

            <hr class="my-8 text-[#E0E0E0]">

            <h3 class="font-bold text-lg mb-4 text-[#696969]">Histórico de Despesas</h3>
            
            <div class="overflow-x-auto rounded-lg border border-[#E0E0E0]">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#F9F9F9] border-b border-[#E0E0E0]">
                        <tr>
                            <th class="p-3 text-xs font-extrabold text-[#696969] uppercase">Data</th>
                            <th class="p-3 text-xs font-extrabold text-[#696969] uppercase">Descrição</th>
                            <th class="p-3 text-xs font-extrabold text-[#696969] uppercase">Fornecedor</th>
                            <th class="p-3 text-xs font-extrabold text-[#696969] uppercase text-right">Valor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E0E0E0]">
                        @forelse($car->costs as $cost)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($cost->data_custo)->format('d/m/Y') }}
                                </td>
                                <td class="p-3 text-sm font-medium text-black">
                                    {{ $cost->descricao }}
                                </td>
                                <td class="p-3 text-sm text-gray-600">
                                    {{ $cost->fornecedor ?? '-' }}
                                </td>
                                <td class="p-3 text-sm font-bold text-[#AD1616]">
                                    <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                        <span>R$ {{ number_format($cost->valor, 2, ',', '.') }}</span>
                                        
                                        <form action="{{ route('costs.destroy', $cost->id) }}" method="post" 
                                            onsubmit="return confirm('Tem certeza que deseja excluir este custo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer text-gray-400 hover:text-red-600 transition">
                                                <x-icons.trash/>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-500 italic">
                                    Nenhum custo lançado para este veículo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-100 border-t border-[#E0E0E0]">
                        <tr>
                            <td colspan="3" class="p-3 text-right font-bold text-gray-700 uppercase text-xs">Total Acumulado:</td>
                            <td class="p-3 text-right font-extrabold text-[#AD1616] text-lg">
                                R$ {{ number_format($car->costs->sum('valor'), 2, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        @else
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="bg-gray-100 p-4 rounded-full mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-700">Nenhum veículo selecionado</h3>
                <p class="text-gray-500 mt-2 mb-6">Utilize o modal de busca no menu ou painel para selecionar um veículo.</p>
                
                <label for="tw-modal" class="bg-[#AD1616] text-white px-6 py-2 rounded cursor-pointer hover:bg-red-800 transition">
                    Buscar Veículo
                </label>
            </div>
        @endif
    </main>

    <script>
        function currencyMask(campo) {
            let valor = campo.value.replace(/\D/g, "");
            if (valor === "") { campo.value = ""; return; }
            valor = (valor / 100).toFixed(2) + "";
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            campo.value = valor;
        }
    </script>
</x-layout>