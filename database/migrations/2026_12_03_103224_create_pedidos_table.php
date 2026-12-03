<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('servicio_id')->constrained('servicios')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->integer('cantidad')->default(1);
            $table->text('descripcion')->nullable();
            $table->decimal('total', 8, 2);
            $table->decimal('adelanto', 8, 2)->default(0);
            $table->decimal('saldo', 8, 2)->default(0);
            $table->string('estado', 20)->default('pendiente'); // pendiente, en_proceso, listo, entregado
            $table->dateTime('fecha_entrega')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};