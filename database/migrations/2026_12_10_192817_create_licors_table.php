<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('marca', 60);
            $table->string('presentacion', 50); // Ej: Botella 750ml
            $table->decimal('precio_cop', 12, 2);
            $table->integer('stock')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licores');
    }
};
