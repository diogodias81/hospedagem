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
        Schema::create('hospedagens_comodidades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hospedagem_id')
                ->constrained('hospedagens')
                ->onDelete('cascade');

            $table->foreignId('comodidade_id')
                ->constrained('comodidades')
                ->onDelete('cascade');

            $table->unique(['hospedagem_id','comodidade_id'])

            ;


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospedagens_comodidades');
    }
};
