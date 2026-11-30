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
        Schema::create('precos_hospedagens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hospedagen_id')
                ->constrained('hospedagens')
                ->onDelete('cascade');

            $table->date('data_inicio');
            $table->date('data_fim');
            $table->decimal('valor_diaria',10,2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('precos_hospedagens');
    }
};
