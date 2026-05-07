<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Car;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
        
            $table
                ->foreignIdFor(Car::class)
                ->constrained()
                ->cascadeOnDelete();
            
            $table->string('nome'); // Ajustado para bater com o form ou mapeie no controller
            $table->string('estado_civil', 30);
            $table->string('cpf', 11); // REMOVIDO ->unique()
            $table->string('rg', 20)->nullable(); // REMOVIDO ->unique() e adicionado nullable
            $table->string('endereco');
            $table->string('telefone', 20);

            // Dados Financeiros
            $table->decimal('valor_total', 12, 2)->unsigned(); // nome sugerido
            $table->string('valor_extenso'); // Faltava este campo
            $table->text('forma_de_pagamento')->nullable();

            $table->string('data_venda');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};