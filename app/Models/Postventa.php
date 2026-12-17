<?php

namespace App\Models;

use App\Models\Concerns\Traducible;
use Illuminate\Database\Eloquent\Model;

class Postventa extends Model
{
    use Traducible;

    /**
     * Las 4 tarjetas de Post Venta: el destino de cada una es fijo, el texto y el orden se editan en el admin.
     * Estos son los textos del Figma, que se usan cuando un campo queda vacío.
     */
    public const TARJETAS = [
        'registro' => ['titulo' => 'Registrá tu producto', 'texto' => 'Activá la garantía y accedé a tu documentación.', 'boton' => 'Registrar', 'destino' => 'Formulario "Registrá tu producto"'],
        'clientes' => ['titulo' => 'Área de clientes', 'texto' => 'Manuales, videos, despieces y repuestos de tu equipo.', 'boton' => 'Ingresar', 'destino' => 'Área clientes (abre el ingreso si no inició sesión)'],
        'sugerencias' => ['titulo' => 'Buzón de sugerencias', 'texto' => 'Contanos cómo mejorar.', 'boton' => 'Enviar', 'destino' => 'Formulario "Buzón de sugerencias"'],
        'arrepentimiento' => ['titulo' => 'Arrepentimiento de compra', 'texto' => 'Gestioná la baja de tu compra online.', 'boton' => 'Gestionar', 'destino' => 'Formulario "Arrepentimiento de compra"'],
    ];

    protected $fillable = [
        'etiqueta',
        'titulo',
        'tarjetas',
    ];

    protected $casts = [
        'tarjetas' => 'array',
    ];

    // Campos que se guardan por idioma (según config/sitio.php)
    protected array $traducibles = [];

    /** Tarjetas en el orden del admin: clave => [titulo, texto, boton, destino] (con los textos del Figma si falta alguno) */
    public function tarjetasOrdenadas(): array
    {
        $guardadas = $this->tarjetas ?? [];
        $lista = [];
        $posicion = 0;

        foreach (self::TARJETAS as $clave => $base) {
            $guardada = $guardadas[$clave] ?? [];
            $lista[$clave] = [
                'titulo' => filled($guardada['titulo'] ?? null) ? $guardada['titulo'] : $base['titulo'],
                'texto' => filled($guardada['texto'] ?? null) ? $guardada['texto'] : $base['texto'],
                'boton' => filled($guardada['boton'] ?? null) ? $guardada['boton'] : $base['boton'],
                'destino' => $base['destino'],
                'orden' => (int) ($guardada['orden'] ?? $posicion),
            ];
            $posicion++;
        }

        uasort($lista, fn ($a, $b) => $a['orden'] <=> $b['orden']);

        return $lista;
    }

    /** Las tarjetas del sitio (sin registro guardado, las del Figma) */
    public static function tarjetasDelSitio(): array
    {
        return (static::first() ?? new static())->tarjetasOrdenadas();
    }
}
