<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresa', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('razon_social')->nullable();
            $table->string('nif_cif', 30)->nullable();
            $table->string('direccion')->nullable();
            $table->string('localidad')->nullable();
            $table->string('provincia')->nullable();
            $table->string('codigo_postal', 10)->nullable();
            $table->string('pais')->default('Espana');
            $table->string('telefono', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('web')->nullable();
            $table->string('logo')->nullable();

            // Configuracion monetaria
            $table->string('moneda', 10)->default('EUR');
            $table->string('simbolo_moneda', 5)->default('EUR');
            $table->enum('posicion_simbolo', ['antes', 'despues'])->default('despues');
            $table->string('separador_decimales', 2)->default(',');
            $table->string('separador_miles', 2)->default('.');
            $table->unsignedTinyInteger('num_decimales')->default(2);
            $table->decimal('iva_general', 5, 2)->default(21.00);
            $table->decimal('iva_reducido', 5, 2)->default(10.00);
            $table->decimal('iva_superreducido', 5, 2)->default(4.00);

            // VeriFactu / TicketBAI
            $table->boolean('verifactu_activo')->default(false);
            $table->boolean('ticketbai_activo')->default(false);
            $table->string('certificado_digital')->nullable();

            // Configuracion impresion
            $table->string('formato_ticket', 30)->default('80mm');
            $table->text('pie_ticket')->nullable();
            $table->text('cabecera_ticket')->nullable();

            // Configuracion operativa
            $table->string('zona_horaria')->default('Europe/Madrid');
            $table->boolean('cobrar_servicio')->default(false);
            $table->decimal('porcentaje_servicio', 5, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresa');
    }
};
