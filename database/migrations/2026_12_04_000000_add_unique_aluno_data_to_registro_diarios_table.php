<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('registro_diarios', function (Blueprint $table) {
            $table->unique(['aluno_id', 'data']);
        });
    }

    public function down(): void
    {
        Schema::table('registro_diarios', function (Blueprint $table) {
            $table->dropUnique(['aluno_id', 'data']);
        });
    }
};
