<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Car;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Cost extends Model
{
    use HasFactory;
    
    protected $fillable = [
            'car_id',
            'descricao',
            'fornecedor',
            'valor',
            'data_custo',
        ];

    public function car(): BelongsTo {
        return $this->belongsTo(Car::class);
    }

    protected function valorFormatado(): Attribute {
        return Attribute::make(
            get: fn () => 'R$' . number_format($this->valor, 2, ',', '.')
        );
    }

    protected function dataFormatada(): Attribute {
        return Attribute::make(
            get: fn () => $this->created_at->format('d/m/Y')
        );
    }
}
