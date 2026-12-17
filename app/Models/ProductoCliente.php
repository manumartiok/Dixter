<?php

namespace App\Models;

use App\Models\Concerns\Traducible;
use Illuminate\Database\Eloquent\Model;

/**
 * Línea de productos del Área clientes ("Documentación de uso y posventa"): no es un producto de la tienda.
 * Todos los clientes ven todas las activas, en el orden del admin.
 * Tiene foto, descripción, modelos, videos (titulo | fuente | archivo o youtube | miniatura)
 * y documentos descargables (titulo | tipo | archivo).
 */
class ProductoCliente extends Model
{
    use Traducible;

    /** Tipos sugeridos para los documentos (se puede escribir otro) */
    public const TIPOS_DOCUMENTO = ['Manual de uso', 'Instructivo', 'Despiece'];

    protected $fillable = [
        'orden',
        'nombre',
        'foto',
        'descripcion',
        'modelos',
        'videos',
        'documentos',
        'active',
    ];

    protected $casts = [
        'videos' => 'array',
        'documentos' => 'array',
        'active' => 'boolean',
    ];

    // Campos que se guardan por idioma (según config/sitio.php)
    protected array $traducibles = [];

    /**
     * Videos completos (sin filas vacías). Cada video es un archivo subido o un link de YouTube,
     * nunca los dos: los de YouTube traen 'youtube_id' para embeberlos en la web.
     */
    public function videosCargados(): array
    {
        $videos = [];

        foreach ($this->videos ?? [] as $video) {
            if (self::fuenteDe($video) === 'youtube') {
                if ($id = self::youtubeId($video['youtube'] ?? null)) {
                    $videos[] = ['archivo' => null, 'youtube_id' => $id] + $video;
                }
            } elseif (!empty($video['archivo'])) {
                $videos[] = ['youtube_id' => null] + $video;
            }
        }

        return $videos;
    }

    /** 'archivo' o 'youtube' (los videos sin fuente son archivos, salvo que solo tengan link) */
    public static function fuenteDe(array $video): string
    {
        $fuente = $video['fuente'] ?? null;

        if (in_array($fuente, ['archivo', 'youtube'], true)) {
            return $fuente;
        }

        return !empty($video['youtube']) && empty($video['archivo']) ? 'youtube' : 'archivo';
    }

    /** ID del video de un link de YouTube (watch, youtu.be, shorts, embed, live) o null si no es válido */
    public static function youtubeId(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $patron = '~^(?:https?://)?(?:www\.|m\.)?(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#/].*)?$~i';

        return preg_match($patron, trim($url), $m) ? $m[1] : null;
    }

    public function documentosCargados(): array
    {
        return array_values(array_filter($this->documentos ?? [], fn ($d) => !empty($d['archivo'])));
    }
}
