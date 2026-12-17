<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Info;
use App\Models\Producto;
use App\Models\Sectore;
use Illuminate\Http\Request;

/**
 * Catálogo público: listado con el árbol de categorías + filtro de precio, y detalle del producto.
 */
class CatalogoController extends Controller
{
    public function index(Request $request)
    {
        $arbol = Categoria::arbol();
        $categoria = $request->filled('categoria')
            ? Categoria::where('active', true)->find($request->integer('categoria'))
            : null;

        // "Ver equipos recomendados" de una aplicación: solo sus productos asignados (de cualquier familia)
        $aplicacion = $request->filled('aplicacion')
            ? Sectore::where('active', true)->find($request->integer('aplicacion'))
            : null;

        // Rango de precios disponible (para el slider)
        $rango = Producto::activos()->where('precio', '>', 0)
            ->selectRaw('MIN(precio) as minimo, MAX(precio) as maximo')->first();
        $rangoMin = (int) floor($rango->minimo ?? 0);
        $rangoMax = (int) ceil($rango->maximo ?? 0);

        $min = $request->filled('min') ? max(0, $request->integer('min')) : null;
        $max = $request->filled('max') ? max(0, $request->integer('max')) : null;

        $productos = Producto::activos()
            ->with('fotos')
            ->when($categoria, fn ($q) => $q->whereHas('categorias', fn ($c) => $c->whereIn('categorias.id', $categoria->idsConDescendientes())))
            ->when($aplicacion, fn ($q) => $q->whereHas('sectores', fn ($s) => $s->where('sectores.id', $aplicacion->id)))
            // con filtro de precio, los "Consultar" (sin precio) quedan afuera
            ->when($min !== null, fn ($q) => $q->where('precio', '>=', $min))
            ->when($max !== null, fn ($q) => $q->where('precio', '<=', $max))
            ->orderByRaw('orden IS NULL, orden')
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        return view('content.web.productos', [
            'arbol' => $arbol,
            'categoria' => $categoria,
            'aplicacion' => $aplicacion,
            'abiertas' => $categoria ? collect($categoria->ancestros())->pluck('id')->all() : [$arbol->first()?->id],
            'productos' => $productos,
            'rangoMin' => $rangoMin,
            'rangoMax' => $rangoMax,
            'min' => $min,
            'max' => $max,
            'favoritos' => $this->favoritosDelUsuario(),
        ]);
    }

    public function show(Producto $producto)
    {
        abort_unless($producto->active, 404);
        $producto->load(['fotos', 'categorias']);
        $principal = $producto->categoriaPrincipal();

        // Tabla "Modelos": este producto + los de su categoría principal que tengan ficha
        $modelos = collect([$producto]);
        if ($principal) {
            $modelos = $modelos->merge(
                $principal->productos()->activos()
                    ->where('productos.id', '!=', $producto->id)
                    ->orderByRaw('orden IS NULL, orden')->orderBy('nombre')
                    ->get()
                    ->filter(fn ($p) => !empty($p->ficha))
                    ->take(3)
            );
        }
        $modelos = $modelos->filter(fn ($p) => !empty($p->ficha))->values();
        $filasModelos = $modelos->flatMap(fn ($p) => collect($p->ficha)->pluck('nombre'))->filter()->unique()->values();

        // Relacionados: los que comparten alguna categoría y, si no alcanza, los de las categorías padre
        $relacionados = collect();
        $propias = $producto->categorias->where('active', true);
        if ($propias->isNotEmpty()) {
            $ids = $propias->flatMap(fn ($c) => ($c->padre ?? $c)->idsConDescendientes())->unique()->values()->all();
            $relacionados = Producto::activos()->with('fotos')
                ->whereHas('categorias', fn ($c) => $c->whereIn('categorias.id', $ids))
                ->where('id', '!=', $producto->id)
                ->withExists(['categorias as comparte_categoria' => fn ($c) => $c->whereIn('categorias.id', $propias->pluck('id'))])
                ->orderByDesc('comparte_categoria')
                ->orderByRaw('orden IS NULL, orden')
                ->take(4)
                ->get();
        }

        return view('content.web.producto-detalle', [
            'producto' => $producto,
            'migas' => $principal?->ancestros() ?? [],
            'modelos' => $modelos,
            'filasModelos' => $filasModelos,
            'relacionados' => $relacionados,
            'info' => Info::first(),
            'favoritos' => $this->favoritosDelUsuario(),
        ]);
    }

    private function favoritosDelUsuario(): array
    {
        $usuario = auth('web_usuario')->user();

        return $usuario ? $usuario->favoritos()->pluck('productos.id')->all() : [];
    }
}
