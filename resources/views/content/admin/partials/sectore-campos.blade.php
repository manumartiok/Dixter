<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Orden</label>
    <input type="text" name="orden" value="{{ old('orden', $item->orden) }}"
           class="w-full border border-gray-300 rounded px-4 py-2">
</div>

{{-- Icono --}}
<div class="mb-4 campo-archivo">
    <label class="block text-gray-700 font-medium mb-2">Ícono (SVG o PNG, 30x30) (2MB máximo)</label>
    <img src="{{ $item->icono }}" alt=""
         class="vista-previa mb-3 max-w-[300px] max-h-[200px] object-cover rounded {{ empty($item->icono) ? 'hidden' : '' }}">
    <input type="file" name="icono" accept="image/*" onchange="previsualizarImagen(this)"
           class="w-full border border-gray-300 rounded px-4 py-2">
    @if (!empty($item->icono))
        <label class="inline-flex items-center gap-2 mt-2 text-sm text-gray-600">
            <input type="checkbox" name="quitar_icono" value="1"> Quitar ícono
        </label>
    @endif
</div>

{{-- Nombre --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $item->nombre) }}"
           class="w-full border border-gray-300 rounded px-4 py-2">
</div>

{{-- Descripcion --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Descripción</label>
    <input type="text" name="descripcion" value="{{ old('descripcion', $item->descripcion) }}"
           class="w-full border border-gray-300 rounded px-4 py-2">
</div>

{{-- Destacado --}}
<div class="mb-4">
    <label class="inline-flex items-center gap-2 text-gray-700 font-medium">
        <input type="hidden" name="destacado" value="0">
        <input type="checkbox" name="destacado" value="1" @checked(old('destacado', $item->destacado))>
        Destacado (se muestra en el Home)
    </label>
</div>

{{-- Equipos recomendados: productos de cualquier familia --}}
@php
    $elegidos = array_map('intval', old('productos', $item->exists ? $item->productos()->pluck('productos.id')->all() : []));
    $todos = \App\Models\Producto::with('categorias')->orderBy('nombre')->get()
        ->sortBy(fn ($p) => in_array($p->id, $elegidos) ? 0 : 1, SORT_REGULAR, false); // los elegidos primero
@endphp
<div class="mb-4" id="equipos-recomendados">
    <label class="block text-gray-700 font-medium mb-1">Equipos recomendados</label>
    <p class="text-sm text-gray-500 mb-2">
        Elegí los productos, de cualquier familia, que se muestran al tocar "Ver equipos recomendados".
        Si no elegís ninguno, el botón lleva a todos los productos.
        <b><span data-contador>{{ count($elegidos) }}</span> seleccionados.</b>
    </p>
    <input type="search" placeholder="Buscar producto o familia..." data-buscar-equipos autocomplete="off"
           class="w-full border border-gray-300 rounded px-4 py-2 mb-2">
    <div class="max-h-[360px] overflow-y-auto rounded border border-gray-300 divide-y bg-white">
        @forelse ($todos as $producto)
            @php $familia = $producto->categoriaPrincipal()?->nombre; @endphp
            <label class="flex cursor-pointer items-center gap-3 px-3 py-2 hover:bg-gray-50"
                   data-equipo="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($producto->nombre . ' ' . $familia)) }}">
                <input type="checkbox" name="productos[]" value="{{ $producto->id }}" @checked(in_array($producto->id, $elegidos))>
                <span>{{ $producto->nombre }}</span>
                <span class="ml-auto text-xs text-gray-500 text-right">
                    {{ $familia }}@if (!$producto->active) <span class="text-red-500">· inactivo</span>@endif
                </span>
            </label>
        @empty
            <p class="px-3 py-2 text-sm text-gray-500">Todavía no hay productos cargados.</p>
        @endforelse
    </div>
</div>

<script>
    (function () {
        const caja = document.getElementById('equipos-recomendados');
        const normalizar = (t) => t.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
        caja.querySelector('[data-buscar-equipos]').addEventListener('input', (e) => {
            const q = normalizar(e.target.value);
            caja.querySelectorAll('[data-equipo]').forEach((fila) => fila.classList.toggle('hidden', !!q && !fila.dataset.equipo.includes(q)));
        });
        caja.addEventListener('change', () => {
            caja.querySelector('[data-contador]').textContent = caja.querySelectorAll('input[name="productos[]"]:checked').length;
        });
    })();
</script>
