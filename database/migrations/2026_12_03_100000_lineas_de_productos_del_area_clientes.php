<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Figma "Zona privada" (Documentación de uso y posventa): cada producto del Área clientes es una
 * "línea de productos" con foto, descripción, modelos y orden. Ya no muestra la advertencia.
 * Los documentos suman "tipo" (Manual de uso, Instructivo, Despiece) y los videos una miniatura opcional,
 * dentro de sus columnas JSON.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('producto_clientes', function (Blueprint $table) {
            $table->string('orden')->nullable()->after('id');
            $table->string('foto')->nullable()->after('nombre');
            $table->text('descripcion')->nullable()->after('foto');
            $table->string('modelos')->nullable()->after('descripcion');
            $table->dropColumn('advertencia');
        });
    }

    public function down(): void
    {
        Schema::table('producto_clientes', function (Blueprint $table) {
            $table->text('advertencia')->nullable();
            $table->dropColumn(['orden', 'foto', 'descripcion', 'modelos']);
        });
    }
};
