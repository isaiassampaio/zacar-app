<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Cost;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;
    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'ano_fab',
        'ano_mod',
        'cor',
        'combustivel',
        'renavam',
        'chassi',
        'quilometragem',
        'valor_aquisicao'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function costs(): HasMany {
        return $this->hasMany(Cost::class);
    }

    protected function placa(): Attribute {
        return Attribute::make(
            set: fn (string $value) => strtoupper(str_replace('-', '', $value)),
        );
    }

    protected static function booted()
    {
        static::saving(function ($veiculo) {
            // Regex para validar padrão Mercosul ou Antigo (AAA-9999)
            $padrao = '/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/'; 
            
            if (!preg_match($padrao, $veiculo->placa)) {
                throw new \InvalidArgumentException("O formato da placa {$veiculo->placa} é inválido.");
            }
        });
    }

    protected function valorFormatado(): Attribute {
        return Attribute::make(
            get: fn () => 'R$' . number_format($this->valor_aquisicao, 2, ',', '.')
        );
    }

    protected function quilometragemFormatada(): Attribute {
        return Attribute::make(
            get: fn () => number_format($this->quilometragem, 0, ',', '.')
        );
    }
}
