<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GestionaArchivos;
use App\Models\Postventa;
use Illuminate\Http\Request;

class PostventaController extends Controller
{
    use GestionaArchivos;

    public function show()
    {
        return view('content.admin.postventa', [
            'item' => Postventa::firstOrCreate([]),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'etiqueta' => 'nullable|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'tarjetas.*.titulo' => 'nullable|string|max:80',
            'tarjetas.*.texto' => 'nullable|string|max:255',
            'tarjetas.*.boton' => 'nullable|string|max:40',
            'tarjetas.*.orden' => 'nullable|integer|min:0|max:99',
        ], [
            'tarjetas.*.titulo.max' => 'El título de cada tarjeta puede tener hasta 80 caracteres.',
            'tarjetas.*.texto.max' => 'El texto de cada tarjeta puede tener hasta 255 caracteres.',
            'tarjetas.*.boton.max' => 'El botón de cada tarjeta puede tener hasta 40 caracteres.',
        ]);

        $item = Postventa::firstOrCreate([]);
        $this->completar($item, $request);
        $item->save();

        return redirect()->route('adm.postventa')
            ->with('success', 'Cambios guardados correctamente.');
    }

    private function completar(Postventa $item, Request $request): void
    {
        $item->etiqueta = $request->input('etiqueta');
        $item->titulo = $request->input('titulo');

        // Tarjetas: solo las 4 conocidas (el destino de cada una es fijo)
        $tarjetas = [];
        foreach (array_keys(Postventa::TARJETAS) as $posicion => $clave) {
            $fila = $request->input("tarjetas.$clave", []);
            $tarjetas[$clave] = [
                'titulo' => $fila['titulo'] ?? null,
                'texto' => $fila['texto'] ?? null,
                'boton' => $fila['boton'] ?? null,
                'orden' => (int) ($fila['orden'] ?? $posicion),
            ];
        }
        $item->tarjetas = $tarjetas;
    }
}
