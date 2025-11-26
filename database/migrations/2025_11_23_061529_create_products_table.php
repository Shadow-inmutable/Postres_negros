<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('size'); 
            
            // 💰 Precio con 2 decimales
            $table->decimal('price', 10, 2)->default(0);

            $table->string('unit', 20);

            // 📦 Cantidad en inventario
            $table->decimal('ammount', 10, 2)->default(0);

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};