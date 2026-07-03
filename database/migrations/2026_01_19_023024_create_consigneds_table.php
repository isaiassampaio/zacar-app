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
        Schema::create('consigneds', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cpf', 11);
            $table->string('telefone', 20);
            $table->string('endereco');
            $table->string('marca');
            $table->string('modelo');
            $table->string('placa', 7);
            $table->string('renavam', 11);
            $table->string('chassi', 17);
            $table->unsignedSmallInteger('ano_fab');
            $table->unsignedSmallInteger('ano_mod');
            $table->string('cor');
            $table->decimal('preco_consignado', 12, 2);
            $table->unsignedInteger('quilometragem');
            $table->string('tanque');
            $table->string('data_hora');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consigneds');
    }
};
