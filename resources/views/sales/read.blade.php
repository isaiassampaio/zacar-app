<x-layout>
    <div class="flex justify-between items-end w-full mb-6">
        <div>
            <h1 class="text-2xl font-semibold">
                Vendas feitas
            </h1>
            <p class="text-[#808080]">
                Listagem completa das vendas cadastradas
            </p>    
        </div>
        
        <a href="{{ route('sales.create') }}" class="bg-black text-white hover:bg-[#202020] px-4 py-2 rounded text-sm font-bold transition">
            + Cadastrar venda
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 bg-white p-4 rounded-lg border border-[#E0E0E0] shadow-sm">
        <div>
            <label for="search-placa" class="block mb-1 text-xs font-bold text-[#696969] uppercase">Filtrar Placa</label>
            <input type="text" id="search-placa" onkeyup="filterTable()" placeholder="Digite a placa..." 
                class="w-full bg-[#F9F9F9] border border-[#E0E0E0] text-gray-900 text-sm rounded focus:ring-black focus:border-black block p-2 transition outline-none">
        </div>
        <div>
            <label for="search-modelo" class="block mb-1 text-xs font-bold text-[#696969] uppercase">Filtrar Modelo</label>
            <input type="text" id="search-modelo" onkeyup="filterTable()" placeholder="Digite o modelo..." 
                class="w-full bg-[#F9F9F9] border border-[#E0E0E0] text-gray-900 text-sm rounded focus:ring-black focus:border-black block p-2 transition outline-none">
        </div>
        <div>
            <label for="search-nome" class="block mb-1 text-xs font-bold text-[#696969] uppercase">Filtrar Cliente</label>
            <input type="text" id="search-nome" onkeyup="filterTable()" placeholder="Digite o nome..." 
                class="w-full bg-[#F9F9F9] border border-[#E0E0E0] text-gray-900 text-sm rounded focus:ring-black focus:border-black block p-2 transition outline-none">
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-[#E0E0E0] overflow-hidden">
        <div class="overflow-x-auto">
            <table id="salesTable" class="w-full text-left border-collapse">
                <thead class="bg-[#F9F9F9] border-b border-[#E0E0E0]">
                    <tr>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Placa</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Marca</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Modelo</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Ano Fab/Mod</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Comprador</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Valor de Venda</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E0E0E0]">
                    @forelse($sales as $sale)
                    <tr class="sale-row hover:bg-gray-50 transition-colors duration-150 group">
                        <td class="p-4 whitespace-nowrap">
                            <span class="target-placa font-bold text-black">{{ $sale->car->placa }}</span>
                        </td>

                        <td class="p-4 whitespace-nowrap">
                            <span class="font-bold text-black">{{ $sale->car->marca }}</span>
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-700 target-modelo">
                            {{ $sale->car->modelo }}
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $sale->car->ano_fab }} / {{ $sale->car->ano_mod }}
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-600 target-nome">
                            {{ $sale->nome }}
                        </td>
                        
                        <td class="p-4 whitespace-nowrap text-sm text-green-800 font-bold">
                            {{ $sale->valor_formatado }}
                        </td>
                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            <a href="{{ route('sales.pdf', $sale) }}">Gerar PDF</a>
                        </td>
                    </tr>
                    @empty
                    <tr id="no-results-row">
                        <td colspan="7" class="p-10 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                <p class="text-lg font-medium">Nenhum veículo encontrado.</p>
                                <p class="text-sm">Tente ajustar os filtros de busca.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($sales, 'links'))
            <div class="p-4 border-t border-[#E0E0E0]">
                {{ $sales->links() }}
            </div>
        @endif
    </div>

    <script>
        function filterTable() {
            const placaInput = document.getElementById('search-placa').value.toLowerCase();
            const modeloInput = document.getElementById('search-modelo').value.toLowerCase();
            const nomeInput = document.getElementById('search-nome').value.toLowerCase();

            const rows = document.querySelectorAll('.sale-row');
            let hasVisibleRows = false;

            rows.forEach(row => {
                const placaText = row.querySelector('.target-placa').textContent.toLowerCase();
                const modeloText = row.querySelector('.target-modelo').textContent.toLowerCase();
                const nomeText = row.querySelector('.target-nome').textContent.toLowerCase();

                const matchesPlaca = placaText.includes(placaInput);
                const matchesModelo = modeloText.includes(modeloInput);
                const matchesNome = nomeText.includes(nomeInput);

                if (matchesPlaca && matchesModelo && matchesNome) {
                    row.style.display = '';
                    hasVisibleRows = true;
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</x-layout>