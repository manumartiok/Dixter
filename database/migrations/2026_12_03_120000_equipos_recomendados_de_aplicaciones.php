<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Aplicaciones (sectores): "Ver equipos recomendados" ya no es un link a una familia,
 * sino una lista de productos elegidos de cualquier familia (tabla producto_sectore).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_sectore', function (Blueprint $table) {
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('sectore_id')->constrained('sectores')->cascadeOnDelete();
            $table->primary(['producto_id', 'sectore_id']);
        });

        Schema::table('sectores', function (Blueprint $table) {
            $table->dropColumn('link');
        });
    }

    public function down(): void
    {
        Schema::table('sectores', function (Blueprint $table) {
            $table->string('link')->nullable();
        });

        Schema::dropIfExists('producto_sectore');
    }
};
