<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A escola do usuário deixa de ser uma coluna:
 *  - professor: tabela escola_professor (N:N);
 *  - responsável: as escolas são as dos alunos vinculados (responsavel_aluno);
 *  - administrador: visão de toda a rede.
 */
return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('usuarios', 'escola_id')) {
            return;
        }

        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['escola_id']);
            $table->dropColumn('escola_id');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->foreignId('escola_id')->nullable()->after('id')->constrained('escolas');
        });
    }
};
