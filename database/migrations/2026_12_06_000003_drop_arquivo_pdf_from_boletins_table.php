<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * O PDF do parecer fica somente na tabela boletim_documentos.
 * A coluna arquivo_pdf (caminho de arquivo) era um resto da primeira versão.
 */
return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('boletins', 'arquivo_pdf')) {
            return;
        }

        Schema::table('boletins', function (Blueprint $table) {
            $table->dropColumn('arquivo_pdf');
        });
    }

    public function down(): void
    {
        Schema::table('boletins', function (Blueprint $table) {
            $table->string('arquivo_pdf')->nullable()->after('observacao');
        });
    }
};
