<x-layout>
    <main class="m-6 p-10 bg-[#FFFFFF]">
        <h1 class="font-bold text-2xl">Novo Contrato / Venda</h1>
        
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

        <p class="text-sm text-[#696969]">Preencha os dados do cliente e da negociação.</p>
        <hr class="mt-1 text-[#696969]">

        <form action="{{ route('sales.store') }}" method="post">
            @csrf
            
            @if(isset($selectedCar) && $selectedCar)
                <input type="hidden" name="car_id" value="{{ $selectedCar->id }}">
                
                <div class="dados_veiculo mt-10 mb-8">
                    <p class="text-[#AD1616] font-semibold text-sm">VEÍCULO DA NEGOCIAÇÃO</p>
                    <hr class="text-[#E0E0E0]">
                    
                    <div class="bg-gray-50 border border-gray-200 rounded p-4 mt-3 grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 font-bold uppercase">Placa</span>
                            <span class="text-xl font-bold uppercase text-black">{{ $selectedCar->placa ?? '---' }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 font-bold uppercase">Marca</span>
                            <span class="text-lg uppercase text-gray-800">{{ $selectedCar->marca ?? '---' }}</span>
                        </div>
                        <div class="flex flex-col md:col-span-2">
                            <span class="text-xs text-gray-500 font-bold uppercase">Modelo e Versão</span>
                            <span class="text-lg uppercase text-gray-800">{{ $selectedCar->modelo ?? '---' }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 font-bold uppercase">Ano Fab/Mod</span>
                            <span class="text-lg uppercase text-gray-800">{{ $selectedCar->ano_fab ?? '--' }} / {{ $selectedCar->ano_mod ?? '--' }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 font-bold uppercase">Cor</span>
                            <span class="text-lg uppercase text-gray-800">{{ $selectedCar->cor ?? '---' }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="dados_cliente mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS DO CLIENTE</p>
                <hr class="text-[#E0E0E0]">
                
                <div class="flex flex-wrap gap-4 items-end mt-3 w-full">
                    <div class="flex flex-col flex-[3] min-w-[200px]">
                        <label for="nome" class="text-sm font-semibold">Nome Completo *</label>
                        <input type="text" name="nome" id="nome" placeholder="Nome do cliente" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('nome') }}">
                    </div>
                    <div class="flex flex-col flex-[1] min-w-[150px]">
                        <label for="estado_civil" class="text-sm font-semibold">Estado Civil *</label>
                        <select name="estado_civil" id="estado_civil" class="bg-white border border-black rounded mt-1 p-2 outline-none cursor-pointer">
                            <option value="" disabled selected>Selecione:</option>
                            <option value="Solteiro">Solteiro(a)</option>
                            <option value="Casado">Casado(a)</option>
                            <option value="Divorciado">Divorciado(a)</option>
                            <option value="Viuvo">Viúvo(a)</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 items-end mt-3 w-full">
                    <div class="flex flex-col flex-1">
                        <label for="cpf" class="text-sm font-semibold">CPF *</label>
                        <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" maxlength="14" oninput="cpfMask(this)" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('cpf') }}">
                    </div>
                    <div class="flex flex-col flex-1">
                        <label for="rg" class="text-sm font-semibold">RG</label>
                        <input type="text" name="rg" id="rg" placeholder="Número do RG" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('rg') }}">
                    </div>
                    <div class="flex flex-col flex-1">
                        <label for="telefone" class="text-sm font-semibold">Telefone/Celular *</label>
                        <input type="text" name="telefone" id="telefone" placeholder="(00) 00000-0000" maxlength="15" oninput="phoneMask(this)" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('telefone') }}">
                    </div>
                </div>

                <div class="flex flex-col mt-3 w-full">
                    <label for="endereco" class="text-sm font-semibold">Endereço Completo *</label>
                    <input type="text" name="endereco" id="endereco" placeholder="Rua, Número, Bairro, Cidade - UF" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('endereco') }}">
                </div>
            </div>

            <div class="dados_pagamento mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS DO PAGAMENTO</p>
                <hr class="text-[#E0E0E0]">

                <div class="mt-4 mb-4">
                    <label class="text-sm font-semibold block mb-2">Envolve veículo na troca? *</label>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="tem_troca" value="nao" checked onclick="toggleTroca(false)" class="accent-black w-4 h-4">
                            <span>Não</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="tem_troca" value="sim" onclick="toggleTroca(true)" class="accent-black w-4 h-4" {{ old('tem_troca') == 'sim' ? 'checked' : '' }}>
                            <span>Sim</span>
                        </label>
                    </div>
                </div>

                <div class="flex flex-col mt-4 w-full">
                    <label for="forma_de_pagamento" class="text-sm font-semibold">
                        Forma de pagamento
                    </label>
                    <textarea 
                        name="forma_de_pagamento" 
                        id="forma_de_pagamento" 
                        rows="3" 
                        placeholder="- R$50.000,00 (cinquenta mil reais) via pix" 
                        class="bg-white border-1 border-black rounded mt-1 p-2 uppercase w-full resize-none">{{ old('forma_de_pagamento') }}</textarea>
                </div>

                <div id="container_veiculo_troca" class="hidden bg-gray-50 p-4 border border-dashed border-gray-400 rounded-md mb-4 mt-4">
                    <p class="text-gray-600 font-bold text-sm mb-2 uppercase">Dados do Veículo de Troca</p>
                    
                    <div class="flex flex-wrap gap-4 items-end mt-3 w-full">
                        <div class="flex flex-col flex-[1] min-w-[150px]">
                            <label for="troca_placa" class="text-sm font-semibold">Placa</label>
                            <input type="text" name="troca[placa]" id="troca_placa" placeholder="ABC1D23" maxlength="7" class="bg-[#F3F3F3] border-1 border-black rounded mt-1 p-2 text-center font-bold uppercase" value="{{ old('troca[placa]') }}">
                        </div>
                        <div class="flex flex-col flex-[2] min-w-[150px]">
                            <label for="troca_marca" class="text-sm font-semibold">Marca</label>
                            <input type="text" name="troca[marca]" id="troca_marca" placeholder="Ex: TOYOTA" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('troca[marca]') }}">
                        </div>                    
                        <div class="flex flex-col flex-[4] min-w-[150px]">
                            <label for="troca_modelo" class="text-sm font-semibold">Modelo e versão</label>
                            <input type="text" name="troca[modelo]" id="troca_modelo" placeholder="Ex: Corolla XEI" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('troca[modelo]') }}">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-4 items-end mt-3">
                        <div class="flex flex-col flex-1">
                            <label for="troca_ano_fab" class="text-sm font-semibold">Ano Fab.</label>
                            <input type="number" name="troca[ano_fab]" id="troca_ano_fab" placeholder="2008" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('troca[ano_fab]') }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="troca_ano_mod" class="text-sm font-semibold">Ano Mod.</label>
                            <input type="number" name="troca[ano_mod]" id="troca_ano_mod" placeholder="2009" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('troca[ano_mod]') }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="troca_cor" class="text-sm font-semibold">Cor</label>
                            <input type="text" name="troca[cor]" id="troca_cor" placeholder="Ex: BRANCA" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('troca[cor]') }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="troca_combustivel" class="text-sm font-semibold">Combustível</label>
                            <select name="troca[combustivel]" id="troca_combustivel" class="bg-white border border-black rounded mt-1 p-2 w-full">
                                <option value="" disabled selected>Selecione:</option>
                                <option value="Flex">Flex</option>
                                <option value="Gasolina">Gasolina</option>
                                <option value="Álcool">Álcool</option>
                                <option value="Diesel">Diesel</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-4 items-end mt-3">
                        <div class="flex flex-col flex-1">
                            <label for="troca_renavam" class="text-sm font-semibold">Renavam</label>
                            <input type="text" name="troca[renavam]" id="troca_renavam" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('troca[renavam]') }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="troca_chassi" class="text-sm font-semibold">Chassi</label>
                            <input type="text" name="troca[chassi]" id="troca_chassi" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('troca[chassi]') }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="troca_km" class="text-sm font-semibold">Quilometragem</label>
                            <input type="text" name="troca[km]" id="troca_km" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('troca[quilometragem]') }}">
                        </div>
                        <div class="flex flex-col flex-1">
                            <label for="troca_valor" class="text-sm font-semibold">Valor Avaliado (R$)</label>
                            <input type="text" name="troca[valor_aquisicao]" id="troca_valor_aquisicao" oninput="currencyMask(this)" placeholder="0,00" class="bg-white border-1 border-black rounded mt-1 p-2 text-right" value="{{ old('troca[valor_aquisicao]') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="dados_contrato mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS DO CONTRATO</p>
                <hr class="text-[#E0E0E0]">
                
                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-1 min-w-[200px]">
                        <label for="valor_total" class="text-sm font-semibold">Valor Total do Contrato *</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3 text-gray-500 text-sm pointer-events-none">R$</span>
                            <input type="text" name="valor_total" id="valor_total" placeholder="0,00" oninput="currencyMask(this)" class="bg-white border border-black rounded mt-1 p-2 pl-10 w-full text-right" value="{{ old('valor_total') }}">
                        </div>
                    </div>

                    <div class="flex flex-col flex-[2] min-w-[300px]">
                        <label for="valor_extenso" class="text-sm font-semibold">Valor por Extenso *</label>
                        <input type="text" name="valor_extenso" id="valor_extenso" placeholder="Ex: Cinquenta mil reais" class="bg-white border border-black rounded mt-1 p-2 uppercase" value="{{ old('valor_extenso') }}">
                    </div>
                </div>

                <div class="flex flex-col mt-3 w-full">
                    <label for="data_venda" class="text-sm font-semibold">Data do Contrato (Por extenso) *</label>
                    <input type="text" name="data_venda" id="data_venda" placeholder="Ex: 15 de Outubro de 2024" class="bg-white border border-black rounded mt-1 p-2 uppercase" value="{{ old('data_venda') }}">
                </div>
            </div>

            <div class="botoes mt-10 gap-3 flex justify-end">
                <button type="button" class="cursor-pointer rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition" onclick="window.history.back()">Cancelar</button>
                <button type="submit" class="bg-black py-2 px-6 cursor-pointer rounded text-white text-sm font-medium hover:bg-gray-800 transition-colors">Gerar Contrato</button>
            </div>

        </form>
    </main>

    <script>
        // Função para mostrar/ocultar os campos de troca
        function toggleTroca(mostrar) {
            const container = document.getElementById('container_veiculo_troca');
            if (mostrar) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }

        // Verifica no carregamento da página se deve mostrar
        document.addEventListener("DOMContentLoaded", function() {
            const radioSim = document.querySelector('input[name="tem_troca"][value="sim"]');
            if (radioSim && radioSim.checked) {
                toggleTroca(true);
            }
        });

        // Máscara de Moeda
        function currencyMask(campo) {
            let valor = campo.value;
            valor = valor.replace(/\D/g, "");
            if (valor === "") { campo.value = ""; return; }
            valor = (valor / 100).toFixed(2) + "";
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            campo.value = valor;
        }

        // Máscara de CPF
        function cpfMask(campo) {
            let v = campo.value;
            v = v.replace(/\D/g, ""); // Remove tudo o que não é dígito
            v = v.replace(/(\d{3})(\d)/, "$1.$2"); // Coloca um ponto entre o terceiro e o quarto dígitos
            v = v.replace(/(\d{3})(\d)/, "$1.$2"); // Coloca um ponto entre o terceiro e o quarto dígitos de novo
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2"); // Coloca um hífen entre o terceiro e o quarto dígitos
            campo.value = v;
        }

        // Máscara de Telefone (Celular e Fixo)
        function phoneMask(campo) {
            let v = campo.value;
            v = v.replace(/\D/g, ""); // Remove tudo o que não é dígito
            v = v.replace(/^(\d{2})(\d)/g, "($1) $2"); // Coloca parênteses em volta dos dois primeiros dígitos
            
            if(v.length > 14) { // Formato 9 dígitos
                v = v.replace(/(\d{5})(\d{4})$/, "$1-$2"); 
            } else { // Formato 8 dígitos
                v = v.replace(/(\d{4})(\d{4})$/, "$1-$2"); 
            }
            campo.value = v;
        }
    </script>
</x-layout>