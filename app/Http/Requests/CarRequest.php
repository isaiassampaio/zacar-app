<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Alterar para true para permitir o processamento
        return true; 
    }

    /**
     * Prepara os dados antes da validação.
     * Aqui transformamos "R$ 1.500,00" em "1500.00" e forçamos uppercase.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            // Transforma placa em maiúsculo e remove hífens se houver
            'placa' => strtoupper(str_replace('-', '', $this->placa)),
            
            // Transforma marca, modelo, cor em maiúsculo
            'marca' => strtoupper($this->marca),
            'modelo' => strtoupper($this->modelo),
            'cor' => strtoupper($this->cor),
            'chassi' => strtoupper($this->chassi),
            
            // Limpa caracteres não numéricos do Renavam
            'renavam' => preg_replace('/\D/', '', $this->renavam),

            // Limpa a formatação de moeda (ex: 50.000,00 -> 50000.00)
            'valor_aquisicao' => $this->valor_aquisicao 
                ? str_replace(',', '.', str_replace('.', '', $this->valor_aquisicao)) 
                : null,
            
            // Garante que quilometragem seja apenas números
            'quilometragem' => preg_replace('/\D/', '', $this->quilometragem),
        ]);
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {

        $car = $this->route('car');
        $id = $car->id ?? null;

        return [
            'placa' => [
                'required', 
                'string', 
                'size:7', 
                Rule::unique('cars', 'placa')->ignore($id)
            ],
            'marca' => ['required', 'string', 'max:50'],
            'modelo' => ['required', 'string', 'max:100'],
            'ano_fab' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'ano_mod' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 2)],
            'cor' => ['required', 'string', 'max:30'],
            'combustivel' => [
                'required', 
                Rule::in(['Gasolina', 'Álcool', 'Flex', 'Diesel', 'GNV', 'Elétrico'])
            ],
            'renavam' => ['required', 'string', 'size:11', Rule::unique('cars', 'renavam')->ignore($id)],
            'chassi' => ['required', 'string', 'size:17', Rule::unique('cars', 'chassi')->ignore($id)],
            'quilometragem' => ['required', 'integer', 'min:0'],
            'valor_aquisicao' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Mensagens de erro personalizadas (opcional, mas recomendado).
     */
    public function messages(): array
    {
        return [
            'placa.size' => 'A placa deve ter exatamente 7 caracteres.',
            'placa.unique' => 'Esta placa já está cadastrada no sistema.',
            'renavam.size' => 'O Renavam deve ter 11 dígitos.',
            'chassi.size' => 'O Chassi deve ter 17 caracteres.',
            'valor_aquisicao.numeric' => 'O valor de aquisição deve ser um número válido.',
            'required' => 'O campo :attribute é obrigatório.',
        ];
    }
}
