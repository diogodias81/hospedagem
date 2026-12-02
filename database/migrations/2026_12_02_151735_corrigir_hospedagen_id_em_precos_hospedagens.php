<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('precos_hospedagens', function (Blueprint $table) {
            $table->renameColumn('hospedagen_id', 'hospedagem_id');
        });
    }

    public function down(): void
    {
        Schema::table('precos_hospedagens', function (Blueprint $table) {
            $table->renameColumn('hospedagem_id', 'hospedagen_id');
        });
    }
};
