<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contrato de Consignação - {{ $consigned->nome }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #111;
        }

        .conteudo {
            margin: 18px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 10px;
        }

        .texto {
            border-top: 2px solid #000;
            padding-top: 14px;
        }

        h2 {
            text-align: center;
            margin: 0 0 18px;
            font-size: 18px;
        }

        h3 {
            margin: 18px 0 8px;
            font-size: 13px;
        }

        p {
            margin: 0 0 10px;
            text-align: justify;
        }

        .assinaturas {
            margin-top: 54px;
            text-align: center;
        }

        .assinaturas p {
            margin-top: 24px;
        }
    </style>
</head>
<body>
<div class="conteudo">
    <div class="logo-container">
        <img src="{{ public_path('img/diautos-logo.png') }}" alt="logo diautos" width="150">
    </div>

    <div class="texto">
        <h2>CONTRATO DE CONSIGNAÇÃO PARA VENDA DE VEÍCULOS</h2>

        <p>
            Contrato de consignação, de um lado, como <strong>CONSIGNANTE</strong>,
            <strong>{{ $consigned->nome }}</strong>, portador do CPF {{ $consigned->cpf }},
            residente à {{ $consigned->endereco }}, fone {{ $consigned->telefone }}, e do outro,
            como <strong>CONSIGNADA</strong>, <strong>DI AUTOS COMERCIO DE AUTOMOVEIS LTDA</strong>,
            empresa comercial de direito privado, inscrita no CNPJ 07.200.112/0001-35, com sede na
            Avenida Tancredo Neves, nº 1343, bairro Bom Jesus, Coronel Fabriciano - MG, fone 3846-4800,
            estabelecidos nos seguintes termos:
        </p>

        <h3>Cláusula 1º - Do objeto</h3>
        <p>
            O CONSIGNANTE, desejando vender seu veículo, marca/modelo {{ $consigned->marca }}/{{ $consigned->modelo }},
            placa {{ $consigned->placa }}, renavam {{ $consigned->renavam }}, chassi {{ $consigned->chassi }},
            {{ $consigned->ano_fab }}/{{ $consigned->ano_mod }} - cor {{ $consigned->cor }},
            coloca-o em consignação por <strong>PRAZO INDETERMINADO</strong>.
        </p>

        <h3>Cláusula 2º - Do preço mínimo</h3>
        <p>
            O preço mínimo estabelecido pelo CONSIGNANTE para efetivação da venda do veículo é de
            <strong>{{ $consigned->preco_consignado_formatado }}</strong>, que deseja receber à vista ou
            em condições a serem ajustadas com a CONSIGNADA.
        </p>

        <h3>Cláusula 3º - Da remuneração</h3>
        <p>
            O CONSIGNANTE pagará à CONSIGNADA pelo serviço de venda prestado o correspondente à diferença
            entre o valor mínimo estabelecido pelo CONSIGNANTE e aquele pelo qual a CONSIGNADA conseguir
            vender o veículo, ficando com o excesso eventualmente apurado na operação.
        </p>

        <h3>Cláusula 4º - Da exclusividade</h3>
        <p>
            Fica estabelecido que, durante a vigência do contrato, a CONSIGNADA terá exclusividade na venda
            do bem dado em consignação, não podendo o CONSIGNANTE vendê-lo nem dar a outrem para fazê-lo,
            sob pena de multa de 10% sobre o valor do bem em caso de infração desta cláusula.
        </p>

        <h3>Cláusula 5º - Da guarda do veículo</h3>
        <p>
            A CONSIGNADA se compromete a cuidar do bem dado em consignação, mantendo-o em boas condições de
            aparência e responsabilizando-se pelo mesmo desde o momento de sua entrada em suas dependências.
        </p>

        <h3>Cláusula 6º - Da eventual troca</h3>
        <p>
            Surgindo possibilidade de troca do veículo por outro, o CONSIGNANTE deverá ser ouvido para apor
            sua anuência, por escrito, assegurando-lhe o recebimento do valor proposto para venda de seu bem
            ou do outro bem, se assim o quiser.
        </p>

        <h3>Cláusula 7º - Das responsabilidades</h3>
        <p>
            O CONSIGNANTE se responsabiliza pelas multas e quaisquer outros ônus que pesem sobre o veículo
            até o momento de sua entrega à CONSIGNADA. A CONSIGNADA se responsabiliza pelo ISS e demais
            encargos decorrentes da transação que vier a efetuar.
        </p>

        <h3>Cláusula 8º - Da desistência</h3>
        <p>
            A desistência do CONSIGNANTE, no período que durar a consignação, o sujeita a multa de 1% sobre
            o valor do bem, bem como ao pagamento do valor de R$ 0,00 referente à lavagem e higienização do
            veículo ora consignado.
        </p>

        <h3>Cláusula 9º - Da conservação e risco</h3>
        <p>
            Fica o CONSIGNANTE ciente de que, no período de vigência, o bem estará coberto pela CONSIGNADA de
            qualquer perda ou dano, bem como multas de trânsito existentes neste período.
        </p>

        <h3>Cláusula 10º - Da entrega</h3>
        <p>
            O veículo acima referido foi entregue pelo consignante no dia {{ $consigned->data_hora }},
            com {{ $consigned->quilometragem_formatada }} KM rodados e {{ $consigned->tanque }}.
        </p>

        <p>
            Estando assim ajustados, assina o presente contrato em duas vias de igual teor e forma,
            elegendo o foro da comarca de Coronel Fabriciano para dirimir quaisquer dúvidas advenientes
            do presente contrato, declinado de outros foros, por mais especiais que sejam.
        </p>

        <div class="assinaturas">
            <p>
                _________________________________________________________________________<br>
                DI AUTOS COMERCIO DE AUTOMOVEIS LTDA<br>
                CONSIGNADA<br><br>
            </p>

            <p>
                _________________________________________________________________________<br>
                {{ $consigned->nome }}<br>
                CONSIGNANTE<br>
            </p>
        </div>
    </div>
</div>
</body>
</html>
