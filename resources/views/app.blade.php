<x-layout>
    <div class="greetings flex justify-between items-start w-full mb-6">
        <div>
            <h1 class="text-2xl font-semibold">
                Painel de Controle
            </h1>
            <p class="text-[#808080]">
                Resumo das atividades da concessionária
            </p>    
        </div>
        <div class="font-bold">
            {{ now()->format('d/m/Y') }}
        </div>
    </div>


    <div class="overview grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
        <div class="bg-white p-4 rounded-lg shadow-sm transition-all duration-300 hover:-translate-y-2">
            <h1 class="font-extrabold text-[#696969] mb-6">
                ÚLTIMA ENTRADA
            </h1>
            @if($car)
            <h3 class="font-bold text-2xl">
                {{ $car->marca }} {{ $car->modelo }}
            </h3>
            <div class="mt-1">
                <p class="text-sm text-[#696969]">{{ $car->ano_mod }}</p>
            </div>
            <div class="flex w-50 justify-between">
                <p class="text-sm text-[#696969]">Placa: {{ $car->placa }}</p>
                <p class="text-sm text-[#696969]">KM: {{ $car->quilometragem_formatada }}</p>
            </div>
            <hr class="text-[#E0E0E0] mt-3">
            <div class="mt-3">
                <p class="text-black text-xl font-bold">
                    {{ $car->valor_formatado }}
                </p>
            </div>
            @else 
                <p class="hover:text-">
                    Nenhum carro cadastrado
                </p>
            @endif
            <div class="button mt-3">
                <a href="{{ route('cars.create') }}" class="bg-white text-[#AD1616] hover:bg-[#AD1616] font-bold border-2 border-[#AD1616] border-solid p-2 rounded w-full block transition duration-150 ease-in-out text-center hover:text-white">+ Cadastrar Novo Veículo</a>
            </div>
        </div>


        <div class="bg-white p-4 rounded-lg shadow-sm transition-all duration-300 hover:-translate-y-2">
            <h1 class="font-extrabold text-[#696969] mb-6">
                CUSTO RECENTE
            </h1>
            @if($cost)
            <h3 class="font-bold text-2xl">
                {{ $cost->descricao }}
            </h3>
            <div class="mt-1">
                <p class="text-sm text-[#696969]">{{ $car_cost->marca }} {{ $car_cost->modelo }}</p>
            </div>
            <div class="flex w-60 justify-between">
                <p class="text-sm text-[#696969]">{{ $cost->fornecedor }}</p>
                <p class="text-sm text-[#696969]">Data: {{ $cost->data_formatada }}</p>
            </div>
            <hr class="text-[#E0E0E0] mt-3">
            <div class="mt-3">
                <p class="text-[#AD1616] text-xl font-bold">
                    - {{ $cost->valor_formatado }}
                </p>
            </div>
            @else 
                <p class="hover:text-">
                    Nenhum custo cadastrado.
                </p>
            @endif
            <div class="button mt-3">
                <label for="tw-modal" class="bg-white text-[#AD1616] hover:bg-[#AD1616] font-bold border-2 border-[#AD1616] border-solid p-2 rounded w-full block transition duration-150 ease-in-out text-center hover:text-white cursor-pointer">
                    + Lançar Custo
                </label>
            </div>
        </div>


        <div class="bg-white p-4 rounded-lg shadow-sm transition-all duration-300 hover:-translate-y-2">
            <h1 class="font-extrabold text-[#696969] mb-6">
                ÚLTIMA VENDA
            </h1>
            @if($sale)
            <h3 class="font-bold text-2xl">
                {{ $car_sale->marca }} {{ $car_sale->modelo }}
            </h3>
            <div class="mt-1">
                <p class="text-sm text-[#696969]">Vendido para: {{ $sale->nome }}</p>
                <p class="text-sm text-[#696969]">Emitido em: {{ $sale->created_at->format('d/m/Y') }}</p>
            </div>
            <hr class="text-[#E0E0E0] mt-3">
            <div class="mt-3">
                <p class="text-[#008000] text-xl font-bold">
                    + {{ $sale->valor_formatado }}
                </p>
            </div>
            @else 
                <p class="hover:text-">
                    Nenhuma venda cadastrada
                </p>
            @endif

            <div class="button mt-3">
                <label for="cv-modal" class="bg-black text-white hover:bg-[#202020] font-bold border-2 border-[#202020] border-solid p-2 rounded w-full block transition duration-150 ease-in-out text-center hover:text-white cursor-pointer">
                    + Cadastrar Nova Venda
                </label>
            </div>
        </div>
    </div>  
  
<div class="relative z-50">
        <input type="checkbox" id="tw-modal" class="peer fixed appearance-none opacity-0">

        <label for="tw-modal" class="pointer-events-none invisible fixed inset-0 flex cursor-pointer items-center justify-center overflow-hidden bg-slate-700/60 opacity-0 transition-all duration-200 ease-in-out peer-checked:pointer-events-auto peer-checked:visible peer-checked:opacity-100 backdrop-blur-sm">
            <label class="max-h-[calc(100vh - 5em)] h-fit max-w-lg w-full scale-90 overflow-y-auto rounded-lg bg-white p-6 text-black shadow-2xl transition cursor-default" for="">
                
                <h3 class="text-xl font-bold border-b pb-2 mb-4 text-[#AD1616]">Localizar para Custo</h3>
                
                <form action="{{ route('cars.search') }}" method="POST">
                    @csrf 
                    <input type="hidden" name="destino" value="custo">

                    <div class="mb-6">
                        <label for="input_placa_custo" class="block text-sm font-medium text-gray-700 mb-2">Digite a Placa</label>
                        <input type="text" name="placa" id="input_placa_custo" placeholder="ABC1234" maxlength="7" required class="w-full rounded-md border border-gray-300 p-3 text-center text-2xl font-bold uppercase tracking-widest focus:border-[#AD1616] focus:outline-none focus:ring-1 focus:ring-[#AD1616]">
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <label for="tw-modal" class="cursor-pointer rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancelar</label>
                        <button type="submit" class="rounded-md bg-[#AD1616] px-6 py-2 text-sm font-medium text-white hover:bg-red-800 transition shadow-md">Buscar</button>
                    </div>
                </form>
            </label>
        </label>
    </div>

    <div class="relative z-50">
        <input type="checkbox" id="cv-modal" class="peer fixed appearance-none opacity-0">

        <label for="cv-modal" class="pointer-events-none invisible fixed inset-0 flex cursor-pointer items-center justify-center overflow-hidden bg-slate-700/60 opacity-0 transition-all duration-200 ease-in-out peer-checked:pointer-events-auto peer-checked:visible peer-checked:opacity-100 backdrop-blur-sm">
            <label class="max-h-[calc(100vh - 5em)] h-fit max-w-lg w-full scale-90 overflow-y-auto rounded-lg bg-white p-6 text-black shadow-2xl transition cursor-default" for="">
                
                <h3 class="text-xl font-bold border-b pb-2 mb-4 text-black">Localizar para Venda</h3>
                
                <form action="{{ route('cars.search') }}" method="POST">
                    @csrf 
                    <input type="hidden" name="destino" value="venda">

                    <div class="mb-6">
                        <label for="input_placa_venda" class="block text-sm font-medium text-gray-700 mb-2">Digite a Placa</label>
                        <input type="text" name="placa" id="input_placa_venda" placeholder="ABC1234" maxlength="7" required class="w-full rounded-md border border-gray-300 p-3 text-center text-2xl font-bold uppercase tracking-widest focus:border-black focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <label for="cv-modal" class="cursor-pointer rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancelar</label>
                        <button type="submit" class="rounded-md bg-black px-6 py-2 text-sm font-medium text-white hover:bg-gray-800 transition shadow-md">Buscar</button>
                    </div>
                </form>
            </label>
        </label>
    </div>
    
</x-layout>