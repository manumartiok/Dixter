<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Post Venta: el texto y el orden de las 4 tarjetas (Registrá tu producto, Área de clientes,
 * Buzón de sugerencias, Arrepentimiento de compra) se editan desde el admin.
 * JSON: { clave: { titulo, texto, boton, orden } }. Lo que quede vacío usa el texto del Figma.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('postventas', function (Blueprint $table) {
            $table->json('tarjetas')->nullable()->after('titulo');
        });
    }

    public function down(): void
    {
        Schema::table('postventas', function (Blueprint $table) {
            $table->dropColumn('tarjetas');
        });
    }
};
