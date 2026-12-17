{{-- Selección múltiple de categorías del producto ($producto es opcional al crear) --}}
@php
    $opciones = \App\Models\Categoria::opcionesParaSelect();
    // tras un error de validación manda lo que se había tildado, aunque sea nada
    $marcadas = session()->hasOldInput()
        ? old('categorias', [])
        : (isset($producto) ? $producto->categorias->pluck('id')->all() : []);
    $marcadas = array_map('intval', $marcadas);
@endphp

<div class="mb-4">
    <span class="block text-gray-700 font-medium mb-2">Categorías</span>
    <div class="max-h-[260px] overflow-y-auto border border-gray-300 rounded px-4 py-2 bg-white">
        @forelse ($opciones as $id => $nombre)
            <label class="flex items-center gap-2 py-1 cursor-pointer">
                <input type="checkbox" name="categorias[]" value="{{ $id }}" @checked(in_array($id, $marcadas, true))>
                <span class="text-gray-700">{{ $nombre }}</span>
            </label>
        @empty
            <p class="text-sm text-gray-400">Todavía no hay categorías.</p>
        @endforelse
    </div>
    <p class="text-sm text-gray-500 mt-1">Podés marcar varias; elegí las más específicas (ej. Profesional Serie 300). Las categorías se editan en <a class="text-blue-600 hover:underline" href="{{ route('adm.categorias') }}">Productos › Categorías</a>.</p>
</div>
