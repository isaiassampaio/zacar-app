<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contrato - {{ $sale->nome }}</title>
    <style>
        body { 
            font-family: sans-serif; 
            font-size: 12px; 
        }
        .conteudo { 
            margin: 10px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 5px;
        }

        .assinaturas { margin-top: 50px; text-align: center; }

        .texto {
            border-top: 2px solid black;
        }
    </style>
</head>
<body>
<div class='conteudo'>
    
        <div class="logo-container">
            <img src="{{ public_path('img/diautos-logo.png') }}" alt="logo diautos" width="150">
        </div>
        <div class="texto">
    <h2>CONTRATO DE COMPRA E VENDA DE VEÍCULO USADO</h2>
        <p>
            <strong>DI AUTOS COM DE AUTOMOVEIS LTDA</strong>, portador do CNPJ <strong>07.200.112/0001-35</strong>, 
            estabelecida a Avenida Tancredo de Almeida Neves, nº 1343, bairro Bom Jesus, na cidade de Coronel Fabriciano - MG, 
            fone 3846-4800, neste ato denominado VENDEDOR;
        </p>

        <p>
            <strong>{{ $sale->nome }}</strong>, brasileiro(a), {{ $sale->estado_civil }}, 
            portador do CPF {{ $sale->cpf }}, RG {{ $sale->rg }}, 
            residente à {{ $sale->endereco }}, fone {{ $sale->telefone }}, neste ato denominado COMPRADOR;
        </p>

        <p>
            Têm entre os mesmos, de maneira justa e acordada, o presente <strong>CONTRATO PARTICULAR DE COMPRA E VENDA DE VEÍCULO USADO</strong>, 
            ficando desde já aceito, pelas cláusulas abaixo descritas.
        </p>

        <h3>Cláusula 1º - Do objeto de contrato</h3>
        <p>O presente contrato tem como OBJETO a venda do veículo, com as características e nas seguintes condições acordadas:</p>
        
        <p>
            <strong>VEÍCULO USADO</strong><br>
            <strong>PLACA: </strong>{{ $sale->car->placa }}<br>
            <strong>MARCA: </strong>{{ $sale->car->marca }}<br>
            <strong>MODELO: </strong>{{ $sale->car->modelo }}<br>
            <strong>COR: </strong>{{ $sale->car->cor }}<br>
            <strong>CHASSI: </strong>{{ $sale->car->chassi }}<br>
            <strong>RENAVAM: </strong>{{ $sale->car->renavam }}<br>
            <strong>ANO/MODELO: </strong>{{ $sale->car->ano_fab }}/{{ $sale->car->ano_mod }}<br>
        </p>

        <h3>Cláusula 2º - Das Responsabilidades do comprador</h3>
        <p>
            O COMPRADOR declara que examinou previamente o veículo, aceitando-o de maneira irretratável, no estado em que se encontra e pelo preço avançado. 
            Por se tratar de um veículo usado, declara ainda que possui conhecimento que o mesmo apresenta desgastes e envelhecimento inerentes ao seu ano de fabricação e quilometragem rodada, 
            porém está em perfeitas condições de uso e funcionamento sem nenhum dano ou vício aparente;
        </p>

        <h3>Cláusula 3º - Do Preço da Venda e da Forma de Pagamento</h3>
        <p>
            O <strong>preço da venda ajustado nesse ato é de R$ {{ number_format($sale->valor_total, 2, ',', '.') }} ({{ $sale->valor_extenso }})</strong>, 
            que o COMPRADOR concorda em realizar o pagamento da seguinte forma:
        </p>
        
        <p>{!! nl2br(e($sale->forma_de_pagamento)) !!}</p>

        <p>
            Parágrafo Primeiro: O contrato de financiamento, se aplicável, é autônomo e desvinculado deste, sujeitando-se à suas cláusulas apenas o COMPRADOR e o AGENTE FINANCEIRO, 
            cabendo apenas a estes as responsabilidades sore indexadores ou critérios de atualização monetária, bem como todas as tarifas incidentes sobre o contrato de financiamento;
        </p>

        <h3>Cláusula 4º - Das Condições Gerais do Contrato</h3>
        <p>
            A responsabilidade sobre o(s) veículo(s) envolvido(s) nesta negociação, até a presente data, no que se referem a ato ilícitos, multas, infrações de trânsito, penalidades, impostos, taxas e acidentes, 
            ou quaisquer outros tipos de mau uso que venham causar prejuízos a quem quer que seja, fica expressamente sob a responsabilidade das partes então proprietária dos veículos passando, pois, 
            a partir desta data, para a responsabilidade do novo proprietário;
        </p>

        <h3>Cláusula 5º - Garantia do Veículo</h3>
        <p>
            O COMPRADOR fica ciente neste ato que o veículo vendido, objeto deste contrato, terá o prazo legal de garantia, estipulado pelo Código de Defesa do Consumidor em seu art. 26, II, qual seja, 
            90 (noventa) dias, por se tratar de bem durável. Tal garantia refere-se aos componentes motor e caixa de marchas, excetuando os demais defeitos que eventualmente vierem a ser apresentados, 
            tais como problemas elétricos e eletrônicos e peças de desgaste do uso normal;
        </p>

        <h3>Cláusula 6ª - Da Rescisão Contratual</h3>
        <p>
            O presente contrato é assinado em caráter irrevogável e irretratável, obrigando as partes, seus herdeiros e sucessores a qualquer título.
        </p>

        <h3>Cláusula 7º - Das Disposições Finais</h3>
        <p>
            O presente contrato passa a vigorar entre as partes a partir da data de assinatura do mesmo, as quais elegem o foro da cidade de Coronel Fabriciano, 
            para dirimirem quaisquer dúvidas provenientes da execução e cumprimento do mesmo.
        </p>

        <p>
            E, por estarem de pleno acordo, as partes assinam o presente CONTRATO DE COMPRA E VENDA DE VEICULO USADO em duas vias de igual teor e forma.
        </p>

        <p><br><br>Coronel Fabriciano, {{ $sale->data_venda }}.</p>

        <div class='assinaturas'>
            <p>_________________________________________________________________________ <br>
            DI AUTOS COM DE AUTOMOVEIS LTDA <br>
            VENDEDOR<br><br></p>

            <p>__________________________________________________________________________<br>
            {{ $sale->nome }} <br>
            COMPRADOR(A) <br></p>
        </div>
    </div>
        </div>
       

</div>

</body>
</html>