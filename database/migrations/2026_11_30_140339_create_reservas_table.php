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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();



            $table->foreignId('hospedagem_id')
                ->constrained('hospedagens')
                ->restrictOnDelete();

            $table->date('data_entrada');
            $table->date('data_saida');
            $table->unsignedInteger('quantidade_hospedes');
            $table->decimal('valor_total',10,2);

            $table->enum('status',[
                'pendente',
                'confirmada',
                'cancelada',
                'concluida,'
            ])->default('pendente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
