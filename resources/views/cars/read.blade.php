<x-layout>
    <div class="flex justify-between items-end w-full mb-6">
        <div>
            <h1 class="text-2xl font-semibold">
                Estoque de Veículos
            </h1>
            <p class="text-[#808080]">
                Listagem completa dos carros disponíveis
            </p>    
        </div>
        
        <a href="{{ route('cars.create') }}" class="bg-black text-white hover:bg-[#202020] px-4 py-2 rounded text-sm font-bold transition">
            + Novo Veículo
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-[#E0E0E0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#F9F9F9] border-b border-[#E0E0E0]">
                    <tr>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Placa</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Marca</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Modelo</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Cor</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Ano Fab/Mod</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Quilometragem</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider">Combustível</th>
                        <th class="p-4 text-xs font-extrabold text-[#696969] uppercase tracking-wider text-right">Valor Aquisição</th>
                        <th></th>
                        <th></th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E0E0E0]">
                    @forelse($cars as $car)
                    <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                        <td class="p-4 whitespace-nowrap">
                            <span class="font-bold text-black">{{ $car->placa }}</span>
                        </td>

                        <td class="p-4 whitespace-nowrap">
                            <span class="font-bold text-black">{{ $car->marca }}</span>
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $car->modelo }}
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $car->cor }}
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $car->ano_fab }} / {{ $car->ano_mod }}
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $car->quilometragem_formatada }} km
                        </td>

                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $car->combustivel == 'Flex' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $car->combustivel == 'Gasolina' ? 'bg-orange-100 text-orange-800' : '' }}
                                {{ $car->combustivel == 'Diesel' ? 'bg-gray-200 text-gray-800' : '' }}
                                {{ $car->combustivel == 'Elétrico' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $car->combustivel == 'Álcool' ? 'bg-red-100 text-red-800' : '' }}
                            ">
                                {{ $car->combustivel }}
                            </span>
                        </td>

                        <td class="p-4 whitespace-nowrap text-right font-bold text-[#AD1616]">
                            {{ $car->valor_formatado }}
                        </td>


                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            <a href="{{ route('cars.edit', $car) }}">
                                <x-icons.edit/>
                            </a>
                        </td>

                        <td class="p-4 whitespace-nowrap text-sm text-gray-600">
                            <form action="{{ route('cars.destroy', $car->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer"><x-icons.trash/></button>
                            </form>
                        </td>
                        

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-10 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                <p class="text-lg font-medium">Nenhum veículo encontrado.</p>
                                <p class="text-sm">Comece adicionando um novo carro ao estoque.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($cars, 'links'))
            <div class="p-4 border-t border-[#E0E0E0]">
                {{ $cars->links() }}
            </div>
        @endif
    </div>
</x-layout>