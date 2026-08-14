<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comandas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->foreignId('mesa_id')->nullable()->constrained('mesas')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->foreignId('caja_id')->nullable()->constrained('cajas')->nullOnDelete();
            $table->enum('tipo', ['mesa', 'barra', 'recoger', 'delivery', 'telefono'])->default('mesa');
            $table->enum('estado', ['abierta', 'enviada', 'preparando', 'lista', 'servida', 'cobrada', 'cancelada'])->default('abierta');
            $table->unsignedTinyInteger('num_comensales')->default(1);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('descuento', 12, 2)->default(0);
            $table->decimal('iva_total', 12, 2)->default(0);
            $table->decimal('servicio', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->dateTime('apertura');
            $table->dateTime('cierre')->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('metodo_pago', ['efectivo', 'tarjeta', 'transferencia', 'bizum', 'mixto', 'otro'])->nullable();
            $table->decimal('pago_efectivo', 12, 2)->default(0);
            $table->decimal('pago_tarjeta', 12, 2)->default(0);
            $table->decimal('cambio', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('comanda_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comanda_id')->constrained('comandas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos');
            $table->string('producto_nombre');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('iva', 5, 2);
            $table->decimal('descuento', 5, 2)->default(0);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);
            $table->enum('estado', ['pendiente', 'enviado', 'preparando', 'listo', 'servido', 'anulado'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->dateTime('enviado_at')->nullable();
            $table->dateTime('listo_at')->nullable();
            $table->dateTime('servido_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comanda_items');
        Schema::dropIfExists('comandas');
    }
};
