<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'nome',
        'estado_civil',
        'cpf',
        'rg',
        'endereco',
        'telefone',
        'valor_total',
        'valor_extenso',
        'forma_de_pagamento',
        'data_venda'
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    protected function valorFormatado(): Attribute {
        return Attribute::make(
            get: fn () => 'R$' . number_format($this->valor_total, 2, ',', '.')
        );
    }
}
