<?php

namespace App\Models;

use App\Models\Concerns\Traducible;
use Illuminate\Database\Eloquent\Model;

/**
 * Aplicación / industria (Home y /aplicaciones). "Ver equipos recomendados" lleva al listado de productos
 * mostrando los productos asignados a la aplicación, que pueden ser de distintas familias.
 */
class Sectore extends Model
{
    use Traducible;

    protected $fillable = [
        'orden',
        'icono',
        'nombre',
        'descripcion',
        'destacado',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'destacado' => 'boolean',
    ];

    // Campos que se guardan por idioma (según config/sitio.php)
    protected array $traducibles = [];

    /** Equipos recomendados (de cualquier familia) */
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_sectore');
    }

    /** Link de "Ver equipos recomendados": el listado filtrado por la aplicación, o todos los productos si no tiene asignados */
    public function urlEquiposRecomendados(): string
    {
        $cantidad = $this->productos_activos_count ?? $this->productos()->activos()->count();

        return $cantidad > 0 ? route('productos', ['aplicacion' => $this->id]) : route('productos');
    }
}
