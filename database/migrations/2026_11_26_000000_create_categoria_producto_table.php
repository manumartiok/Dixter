<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Un producto puede estar en varias categorías: la columna productos.categoria_id
 * pasa a la tabla intermedia categoria_producto (conservando lo ya asignado).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_producto', function (Blueprint $table) {
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->primary(['categoria_id', 'producto_id']);
        });

        DB::table('categoria_producto')->insertUsing(
            ['categoria_id', 'producto_id'],
            DB::table('productos')->select('categoria_id', 'id')->whereNotNull('categoria_id')
        );

        Schema::table('productos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('categoria_id');
        });
    }

    /** Al volver atrás cada producto conserva una sola de sus categorías */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->foreignId('categoria_id')->nullable()->after('marca_id')->constrained('categorias')->nullOnDelete();
        });

        DB::table('categoria_producto')
            ->selectRaw('producto_id, MIN(categoria_id) as categoria_id')
            ->groupBy('producto_id')
            ->get()
            ->each(fn ($fila) => DB::table('productos')->where('id', $fila->producto_id)->update(['categoria_id' => $fila->categoria_id]));

        Schema::dropIfExists('categoria_producto');
    }
};
