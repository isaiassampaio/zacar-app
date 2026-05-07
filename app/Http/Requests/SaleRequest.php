<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepara os dados antes da validação.
     */
    protected function prepareForValidation()
    {
// Se houver dados de troca, precisamos limpar o valor monetário
    if ($this->has('troca')) {
        $troca = $this->troca;

        // Limpa a formatação de moeda do carro da troca (ex: 50.000,00 -> 50000.00)
        if (isset($troca['valor_aquisicao'])) {
            $troca['valor_aquisicao'] = str_replace(',', '.', str_replace('.', '', $troca['valor_aquisicao']));
        }
        
        // Remove caracteres não numéricos do KM
        if (isset($troca['km'])) {
            $troca['km'] = preg_replace('/\D/', '', $troca['km']);
        }
        
        // Remove traço da placa
        if (isset($troca['placa'])) {
            $troca['placa'] = strtoupper(str_replace('-', '', $troca['placa']));
        }

        // Atualiza o request com os dados limpos da troca
        $this->merge(['troca' => $troca]);
    }

        // Limpa o valor total da venda também
        $this->merge([
            'valor_total' => $this->valor_total 
                ? str_replace(',', '.', str_replace('.', '', $this->valor_total)) 
                : null,
                
            // Se precisar forçar algum uppercase na venda:
            'nome' => mb_strtoupper($this->nome),
            'cpf' => preg_replace('/\D/', '', $this->cpf),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Veículo Principal
            'car_id' => ['required', 'exists:cars,id'],

            // Cliente
            'nome' => ['required', 'string', 'max:255'],
            'estado_civil' => ['required', Rule::in(['Solteiro', 'Casado', 'Divorciado', 'Viuvo'])],
            'cpf' => ['required', 'string'], // CPF limpo tem 11
            'rg' => ['nullable', 'string', 'max:20'],
            'telefone' => ['required', 'string', 'min:10', 'max:20'], // Considerando DDD + numero
            'endereco' => ['required', 'string', 'max:255'],

            // Pagamento
            'tem_troca' => ['required', 'in:sim,nao'],
            'forma_de_pagamento' => ['nullable', 'string'],
            'valor_total' => ['required', 'numeric', 'min:0'],
            'valor_extenso' => ['required', 'string'],
            'data_venda' => ['required', 'string'],

            // Validação Condicional da Troca (Só valida se tem_troca == sim)
            'troca.placa' => ['required_if:tem_troca,sim', 'nullable', 'string', 'size:7'],
            'troca.marca' => ['required_if:tem_troca,sim', 'nullable', 'string', 'max:50'],
            'troca.modelo' => ['required_if:tem_troca,sim', 'nullable', 'string', 'max:100'],
            'troca.ano_fab' => ['required_if:tem_troca,sim', 'nullable', 'integer', 'min:1900'],
            'troca.ano_mod' => ['required_if:tem_troca,sim', 'nullable', 'integer', 'min:1900'],
            'troca.cor' => ['required_if:tem_troca,sim', 'nullable', 'string', 'max:30'],
            'troca.combustivel' => ['required_if:tem_troca,sim', 'nullable', Rule::in(['Gasolina', 'Álcool', 'Flex', 'Diesel', 'GNV', 'Elétrico'])],
            'troca.renavam' => ['required_if:tem_troca,sim', 'nullable', 'string', 'size:11'],
            'troca.chassi' => ['required_if:tem_troca,sim', 'nullable', 'string', 'size:17'],
            'troca.km' => ['required_if:tem_troca,sim', 'nullable', 'integer', 'min:0'],
            'troca.valor_aquisicao' => ['required_if:tem_troca,sim', 'nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Mensagens personalizadas
     */
    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'required_if' => 'O campo :attribute é obrigatório quando há veículo na troca.',
            'cliente_cpf.size' => 'O CPF deve conter 11 dígitos.',
            'troca.placa.size' => 'A placa do veículo de troca deve ter 7 caracteres.',
        ];
    }

    /**
     * Mapeamento de nomes amigáveis para os atributos
     */
    public function attributes(): array
    {
        return [
            'car_id' => 'veículo da negociação',
            'cliente_nome' => 'nome do cliente',
            'cliente_cpf' => 'CPF',
            'troca.placa' => 'placa da troca',
            'troca.valor_aquisicao' => 'valor da troca',
            // Adicione outros conforme necessário
        ];
    }
}