<x-layout>
    <main class="m-6 p-10 bg-[#FFFFFF]">
        <h1 class="font-bold text-2xl">Novo Contrato de Consignação</h1>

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

        <p class="text-sm text-[#696969]">Preencha os dados do consignante e do veículo para gerar e salvar o contrato em PDF.</p>
        <hr class="mt-1 text-[#696969]">

        <form action="{{ route('consigneds.store') }}" method="post">
            @csrf

            <div class="dados_cliente mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS DO CONSIGNANTE</p>
                <hr class="text-[#E0E0E0]">

                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-[3] min-w-[220px]">
                        <label for="nome" class="text-sm font-semibold">Nome Completo *</label>
                        <input type="text" name="nome" id="nome" placeholder="Nome do consignante" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('nome') }}">
                    </div>
                    <div class="flex flex-col flex-1 min-w-[160px]">
                        <label for="cpf" class="text-sm font-semibold">CPF *</label>
                        <input type="text" name="cpf" id="cpf" maxlength="14" placeholder="000.000.000-00" oninput="cpfMask(this)" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('cpf') }}">
                    </div>
                    <div class="flex flex-col flex-1 min-w-[160px]">
                        <label for="telefone" class="text-sm font-semibold">Telefone *</label>
                        <input type="text" name="telefone" id="telefone" maxlength="15" placeholder="(00) 00000-0000" oninput="phoneMask(this)" class="bg-white border-1 border-black rounded mt-1 p-2" value="{{ old('telefone') }}">
                    </div>
                </div>

                <div class="flex flex-col mt-3 w-full">
                    <label for="endereco" class="text-sm font-semibold">Endereço Completo *</label>
                    <input type="text" name="endereco" id="endereco" placeholder="Rua, número, bairro, cidade - UF" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('endereco') }}">
                </div>
            </div>

            <div class="dados_veiculo mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS DO VEÍCULO CONSIGNADO</p>
                <hr class="text-[#E0E0E0]">

                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-[2] min-w-[180px]">
                        <label for="marca" class="text-sm font-semibold">Marca *</label>
                        <input type="text" name="marca" id="marca" placeholder="Ex: TOYOTA" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('marca') }}">
                    </div>
                    <div class="flex flex-col flex-[4] min-w-[220px]">
                        <label for="modelo" class="text-sm font-semibold">Modelo *</label>
                        <input type="text" name="modelo" id="modelo" placeholder="Ex: COROLLA XEI" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('modelo') }}">
                    </div>
                    <div class="flex flex-col flex-[1] min-w-[150px]">
                        <label for="placa" class="text-sm font-semibold">Placa *</label>
                        <input type="text" name="placa" id="placa" maxlength="7" placeholder="ABC1D23" oninput="plateMask(this)" class="bg-white border-1 border-black rounded mt-1 p-2 text-center font-bold uppercase" value="{{ old('placa') }}">
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-1 min-w-[150px]">
                        <label for="renavam" class="text-sm font-semibold">Renavam *</label>
                        <input type="text" name="renavam" id="renavam" maxlength="11" placeholder="Apenas números" oninput="onlyNumbers(this)" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('renavam') }}">
                    </div>
                    <div class="flex flex-col flex-[2] min-w-[180px]">
                        <label for="chassi" class="text-sm font-semibold">Chassi *</label>
                        <input type="text" name="chassi" id="chassi" maxlength="17" placeholder="Número do chassi" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('chassi') }}">
                    </div>
                    <div class="flex flex-col flex-1 min-w-[120px]">
                        <label for="ano_fab" class="text-sm font-semibold">Ano Fab. *</label>
                        <input type="number" name="ano_fab" id="ano_fab" min="1900" placeholder="2020" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('ano_fab') }}">
                    </div>
                    <div class="flex flex-col flex-1 min-w-[120px]">
                        <label for="ano_mod" class="text-sm font-semibold">Ano Mod. *</label>
                        <input type="number" name="ano_mod" id="ano_mod" min="1900" placeholder="2021" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('ano_mod') }}">
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-[2] min-w-[180px]">
                        <label for="cor" class="text-sm font-semibold">Cor *</label>
                        <input type="text" name="cor" id="cor" placeholder="Ex: BRANCA" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('cor') }}">
                    </div>
                    <div class="flex flex-col flex-[2] min-w-[180px]">
                        <label for="quilometragem" class="text-sm font-semibold">Quilometragem *</label>
                        <input type="text" name="quilometragem" id="quilometragem" placeholder="0" oninput="onlyNumbers(this)" class="bg-white border-1 border-black rounded mt-1 p-2 uppercase" value="{{ old('quilometragem') }}">
                    </div>
                    <div class="flex flex-col flex-[3] min-w-[220px]">
                        <label for="tanque" class="text-sm font-semibold">Nível do tanque *</label>
                        <select name="tanque" id="tanque" class="bg-white border border-black rounded mt-1 p-2 outline-none cursor-pointer">
                            <option value="" disabled {{ old('tanque') ? '' : 'selected' }}>Selecione:</option>
                            <option value="Acima da reserva" {{ old('tanque') === 'Acima da reserva' ? 'selected' : '' }}>Acima da reserva</option>
                            <option value="Na reserva" {{ old('tanque') === 'Na reserva' ? 'selected' : '' }}>Na reserva</option>
                            <option value="Abaixo da reserva" {{ old('tanque') === 'Abaixo da reserva' ? 'selected' : '' }}>Abaixo da reserva</option>
                            <option value="Cheio" {{ old('tanque') === 'Cheio' ? 'selected' : '' }}>Cheio</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="dados_contrato mt-10">
                <p class="text-[#AD1616] font-semibold text-sm">DADOS DO CONTRATO</p>
                <hr class="text-[#E0E0E0]">

                <div class="flex flex-wrap gap-4 items-end mt-3">
                    <div class="flex flex-col flex-1 min-w-[200px]">
                        <label for="preco_consignado" class="text-sm font-semibold">Preço mínimo consignado *</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3 text-gray-500 text-sm pointer-events-none">R$</span>
                            <input type="text" name="preco_consignado" id="preco_consignado" placeholder="0,00" oninput="currencyMask(this)" class="bg-white border border-black rounded mt-1 p-2 pl-10 w-full text-right" value="{{ old('preco_consignado') }}">
                        </div>
                    </div>

                    <div class="flex flex-col flex-[3] min-w-[260px]">
                        <label for="data_hora" class="text-sm font-semibold">Data e hora da entrega *</label>
                        <input type="text" name="data_hora" id="data_hora" placeholder="Ex: 15 de Outubro de 2024, às 10:30" class="bg-white border border-black rounded mt-1 p-2 uppercase" value="{{ old('data_hora') }}">
                    </div>
                </div>
            </div>

            <div class="botoes mt-10 gap-3 flex justify-end">
                <button type="button" class="cursor-pointer rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition" onclick="window.history.back()">Cancelar</button>
                <button type="submit" class="bg-black py-2 px-6 cursor-pointer rounded text-white text-sm font-medium hover:bg-gray-800 transition-colors">Gerar contrato</button>
            </div>
        </form>
    </main>

    <script>
        function currencyMask(campo) {
            let valor = campo.value.replace(/\D/g, "");

            if (valor === "") {
                campo.value = "";
                return;
            }

            valor = (valor / 100).toFixed(2) + "";
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");

            campo.value = valor;
        }

        function cpfMask(campo) {
            let valor = campo.value.replace(/\D/g, "").slice(0, 11);
            valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
            valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
            valor = valor.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            campo.value = valor;
        }

        function phoneMask(campo) {
            let valor = campo.value.replace(/\D/g, "").slice(0, 11);

            if (valor.length > 10) {
                valor = valor.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, "($1) $2-$3");
            } else {
                valor = valor.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, "($1) $2-$3");
            }

            campo.value = valor;
        }

        function plateMask(campo) {
            campo.value = campo.value.toUpperCase().replace(/[^A-Z0-9]/g, "").slice(0, 7);
        }

        function onlyNumbers(campo) {
            campo.value = campo.value.replace(/\D/g, "");
        }
    </script>
</x-layout>
