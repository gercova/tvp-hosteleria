<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // La columna ya forma parte de create_empresa_table; solo se anade
        // si por alguna razon no existiera (evita error 1060 en migrate:fresh).
        if (! Schema::hasColumn('empresa', 'posicion_simbolo')) {
            Schema::table('empresa', function (Blueprint $table) {
                $table->enum('posicion_simbolo', ['antes', 'despues'])
                      ->default('despues')
                      ->after('simbolo_moneda');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('empresa', 'posicion_simbolo')) {
            Schema::table('empresa', function (Blueprint $table) {
                $table->dropColumn('posicion_simbolo');
            });
        }
    }
};
