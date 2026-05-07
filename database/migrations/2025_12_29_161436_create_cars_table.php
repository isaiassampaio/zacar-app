<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('placa', 7)->unique()->comment('Padrão Mercosul ou Antigo');
            $table->string('marca', 50)->index();
            $table->string('modelo', 100)->index();
            $table->unsignedSmallInteger('ano_fab');
            $table->unsignedSmallInteger('ano_mod');
            $table->unsignedInteger('quilometragem')->default(0);
            $table->string('renavam', 11)->unique();
            $table->string('chassi', 17)->unique();
            $table->string('cor', 30);
            $table->enum('combustivel', ['Gasolina', 'Álcool', 'Flex', 'Diesel', 'GNV', 'Elétrico'])->default('Flex');
            $table->decimal('valor_aquisicao', 12, 2)->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
