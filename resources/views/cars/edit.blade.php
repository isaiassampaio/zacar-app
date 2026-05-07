<x-layout>
    <main class="m-6 p-10 bg-[#FFFFFF]">
        <h1 class="font-bold text-2xl">Atualizar veículo</h1>
        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4">
                <strong class="font-bold">Ops! Algo deu errado:</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <p class="text-sm text-[#696969]">Preencha os dados abaixo para atualizar um carro do estoque.</p>
        <hr class="mt-1 text-[#696969]">
        <form action="{{ route('cars.update', $car->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="dados_basicos mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS BÁSICOS</p>
                <hr class="text-[#E0E0E0]">
                <div class="flex flex-wrap gap-4 items-end mt-3 w-full">
                    <div class="flex flex-col flex-[1] min-w-[150px]">
                        <label for="placa" class="text-sm font-semibold">
                            Placa *
                        </label>
                        <input type="text" name="placa" id="placa" placeholder="ABC1D23" maxlength="7" class="bg-[#F3F3F3] border-1 border-black rounded mt-1 p-2 text-center font-bold uppercase" value="{{ $car->placa }}">
                    </div>
                    <div class="flex flex-col flex-[2] min-w-[150px]">
                        <label for="marca" class="text-sm font-semibold grid grid-row">
                            Marca *
                        </label>
                        <input type="text" name="marca" id="marca" placeholder="Ex: TOYOTA" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->marca }}">
                    </div>                    
                    <div class="flex flex-col flex-[4] min-w-[150px]">
                        <label for="placa" class="text-sm font-semibold grid grid-row">
                            Modelo e versão *
                        </label>
                        <input type="text" name="modelo" id="modelo" placeholder="Ex: Corolla XEI 2.0 Automático" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->modelo }}">
                    </div>
                </div>
            </div>


            <div class="detalhes mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DETALHES & DOCUMENTAÇÃO</p>
                <hr class="text-[#E0E0E0]">
                
                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-1">
                        <label for="ano_fab" class="text-sm font-semibold grid grid-row">
                            Ano Fab. *
                        </label>
                        <input type="number" name="ano_fab" id="ano_fab" min="1980" placeholder="2008" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->ano_fab }}">
                    </div>
                    <div class="flex flex-col flex-1">
                        <label for="ano_mod" class="text-sm font-semibold grid grid-row">
                            Ano Mod. *
                        </label>
                        <input type="number" name="ano_mod" id="ano_mod" min="1980" placeholder="2009" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->ano_mod }}">
                    </div>
                    <div class="flex flex-col flex-1">
                        <label for="cor" class="text-sm font-semibold grid grid-row">
                            Cor *
                        </label>
                        <input type="text" name="cor" id="cor" placeholder="Ex: BRANCA" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->cor }}">
                    </div>
                    <div class="flex flex-col flex-1">
                        <label for="combustivel" class="text-sm font-semibold grid grid-row">
                            Combustível *
                        </label>
                        <select name="combustivel" id="combustivel" required
                                    class="bg-white border border-black rounded mt-1 p-2 focus:ring-2 focus:ring-[#AD1616] outline-none appearance-none cursor-pointer" value="{{ $car->combustivel }}">
                                <option value="{{ $car->combustivel }}" disabled selected>Selecione:</option>
                                <option value="Flex">Flex</option>
                                <option value="Gasolina">Gasolina</option>
                                <option value="Álcool">Álcool</option>
                                <option value="Diesel">Diesel</option>
                                <option value="GNV">GNV</option>
                                <option value="Elétrico">Elétrico</option>
                            </select>
                    </div>
                </div>

                    <div class="flex flex-wrap gap-4 items-end mt-3">
                        <div class="flex flex-col flex-1">
                            <label for="renavam" class="text-sm font-semibold grid grid-row">
                            Renavam *
                            </label>
                           <input type="text" name="renavam" id="renavam" maxlength="11" placeholder="Apenas números" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->renavam }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="chassi" class="text-sm font-semibold grid grid-row">
                            Chassi *
                            </label>
                           <input type="text" name="chassi" id="chassi" placeholder="Número do Chassi" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ $car->chassi }}">
                        </div>
                    </div>
            </div>

            <div class="estado mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">ESTADO & VALOR</p>
                <hr class="text-[#E0E0E0]">
                
                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-1">
                        <label for="quilometragem" class="text-sm font-semibold">Quilometragem *</label>
                        <input type="text" name="quilometragem" id="quilometragem" placeholder="0" class="bg-white border border-black rounded mt-1 p-2 uppercase" value="{{ $car->quilometragem }}">
                    </div>

                    <div class="flex flex-col flex-1">
                        <label for="valor_aquisicao" class="text-sm font-semibold">Valor de Aquisição *</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3 text-gray-500 text-sm pointer-events-none">R$</span>
                            <input type="text" 
                                   name="valor_aquisicao" 
                                   id="valor_aquisicao" 
                                   placeholder="0,00" 
                                   oninput="currencyMask(this)" 
                                   class="bg-white border border-black rounded mt-1 p-2 pl-10 w-full text-right"
                                   value="{{ $car->valor_aquisicao }}">
                        </div>
                    </div>
                </div>
            </div> <div class="botoes mt-10 gap-3 flex justify-end">
                <button type="button" class="cursor-pointer rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition" onclick="window.history.back()">Cancelar</button>
                <button type="submit" class="bg-black py-2 px-6 cursor-pointer rounded text-white text-sm font-medium hover:bg-gray-800 transition-colors">Atualizar veículo</button>
            </div>

        </form>
    </main>

    <script>
        function currencyMask(campo) {
            let valor = campo.value;

            // Remove tudo que não é dígito (impede digitar letras)
            valor = valor.replace(/\D/g, "");

            if (valor === "") {
                campo.value = "";
                return;
            }

            // Lógica de "Caixa Eletrônico" (preenche da direita para esquerda)
            valor = (valor / 100).toFixed(2) + "";
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");

            campo.value = valor;
        }
    </script>
</x-layout>