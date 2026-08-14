<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained('salones')->cascadeOnDelete();
            $table->string('numero', 20);
            $table->string('nombre')->nullable();
            $table->unsignedTinyInteger('capacidad')->default(4);
            $table->enum('estado', ['libre', 'ocupada', 'reservada', 'cuenta', 'fuera_servicio'])->default('libre');
            $table->integer('pos_x')->default(0);
            $table->integer('pos_y')->default(0);
            $table->enum('forma', ['rectangulo', 'circulo', 'cuadrado'])->default('rectangulo');
            $table->boolean('activa')->default(true);
            $table->timestamps();
            $table->unique(['salon_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};
