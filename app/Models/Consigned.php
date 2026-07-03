<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Consigned extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'endereco',
        'marca',
        'modelo',
        'placa',
        'renavam',
        'chassi',
        'ano_fab',
        'ano_mod',
        'cor',
        'preco_consignado',
        'quilometragem',
        'tanque',
        'data_hora',
        'pdf_path',
    ];

    protected function precoConsignadoFormatado(): Attribute
    {
        return Attribute::make(
            get: fn () => 'R$' . number_format((float) $this->preco_consignado, 2, ',', '.')
        );
    }

    protected function quilometragemFormatada(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format((int) $this->quilometragem, 0, ',', '.')
        );
    }
}
