<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsignedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => mb_strtoupper(trim((string) $this->nome)),
            'cpf' => preg_replace('/\D/', '', (string) $this->cpf),
            'telefone' => preg_replace('/\D/', '', (string) $this->telefone),
            'endereco' => mb_strtoupper(trim((string) $this->endereco)),
            'marca' => mb_strtoupper(trim((string) $this->marca)),
            'modelo' => mb_strtoupper(trim((string) $this->modelo)),
            'placa' => strtoupper(str_replace('-', '', (string) $this->placa)),
            'renavam' => preg_replace('/\D/', '', (string) $this->renavam),
            'chassi' => mb_strtoupper(trim((string) $this->chassi)),
            'cor' => mb_strtoupper(trim((string) $this->cor)),
            'quilometragem' => preg_replace('/\D/', '', (string) $this->quilometragem),
            'preco_consignado' => $this->preco_consignado
                ? str_replace(',', '.', str_replace('.', '', (string) $this->preco_consignado))
                : null,
            'tanque' => trim((string) $this->tanque),
            'data_hora' => trim((string) $this->data_hora),
        ]);
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'cpf' => ['required', 'string', 'size:11'],
            'telefone' => ['required', 'string', 'min:10', 'max:20'],
            'endereco' => ['required', 'string', 'max:255'],
            'marca' => ['required', 'string', 'max:100'],
            'modelo' => ['required', 'string', 'max:150'],
            'placa' => ['required', 'string', 'size:7'],
            'renavam' => ['required', 'string', 'size:11'],
            'chassi' => ['required', 'string', 'size:17'],
            'ano_fab' => ['required', 'integer', 'min:1900'],
            'ano_mod' => ['required', 'integer', 'min:1900'],
            'cor' => ['required', 'string', 'max:50'],
            'preco_consignado' => ['required', 'numeric', 'min:0'],
            'quilometragem' => ['required', 'integer', 'min:0'],
            'tanque' => ['required', 'string', 'max:255'],
            'data_hora' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'nome do consignante',
            'cpf' => 'CPF',
            'telefone' => 'telefone',
            'endereco' => 'endereço',
            'marca' => 'marca',
            'modelo' => 'modelo',
            'placa' => 'placa',
            'renavam' => 'renavam',
            'chassi' => 'chassi',
            'ano_fab' => 'ano de fabricação',
            'ano_mod' => 'ano modelo',
            'cor' => 'cor',
            'preco_consignado' => 'preço mínimo consignado',
            'quilometragem' => 'quilometragem',
            'tanque' => 'nível do tanque',
            'data_hora' => 'data e hora de entrega',
        ];
    }
}
