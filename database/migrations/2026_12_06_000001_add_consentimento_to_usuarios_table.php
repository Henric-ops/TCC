<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->timestamp('consentimento_em')->nullable()->after('status');
            $table->string('consentimento_versao', 20)->nullable()->after('consentimento_em');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['consentimento_em', 'consentimento_versao']);
        });
    }
};
