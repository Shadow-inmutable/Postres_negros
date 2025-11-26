<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();

            // Tipo de movimiento (entrada, salida, venta, compra, etc.)
            $table->string('type', 20);

            // Cantidad del movimiento
            $table->decimal('ammount', 10, 2)->default(0);

            // Punto de venta o ubicación
            $table->string('sale_point', 50);

            $table->text('note')->nullable();

            // Relación con productos
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};