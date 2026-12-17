{{-- Línea de productos del Área clientes (Figma: Zona privada / Documentación de uso y posventa) --}}
@php $input = 'w-full border border-gray-300 rounded px-4 py-2'; @endphp

<div class="grid grid-cols-1 md:grid-cols-[160px_1fr] gap-4">
    {{-- Orden --}}
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Orden</label>
        <input type="text" name="orden" value="{{ old('orden', $item->orden) }}" placeholder="AA" class="{{ $input }}">
        <p class="text-xs text-gray-500 mt-1">También se ordena arrastrando en el listado.</p>
    </div>

    {{-- Nombre --}}
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Nombre de la línea *</label>
        <input type="text" name="nombre" required value="{{ old('nombre', $item->nombre) }}" placeholder="Aspiradoras SV Classic" class="{{ $input }}">
    </div>
</div>

{{-- Foto --}}
<div class="mb-4 campo-archivo">
    <label class="block text-gray-700 font-medium mb-2">Foto (cuadrada, se muestra a 300x300) (5MB máximo)</label>
    <img src="{{ $item->foto }}" alt=""
         class="vista-previa mb-3 max-w-[200px] max-h-[200px] object-contain rounded border bg-gray-50 {{ empty($item->foto) ? 'hidden' : '' }}">
    <input type="file" name="foto" accept="image/*" onchange="previsualizarImagen(this)" class="{{ $input }}">
    @if (!empty($item->foto))
        <label class="mt-2 inline-flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="quitar_foto" value="1"> Quitar foto
        </label>
    @endif
</div>

{{-- Descripción --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Descripción</label>
    <textarea name="descripcion" rows="3" class="{{ $input }}"
              placeholder="Documentación de uso y posventa de aspiradoras de 60, 80 y 200 litros de capacidad...">{{ old('descripcion', $item->descripcion) }}</textarea>
</div>

{{-- Modelos --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Modelos</label>
    <input type="text" name="modelos" value="{{ old('modelos', $item->modelos) }}" placeholder="2053, 2054, 2073 y 2074" class="{{ $input }}">
    <p class="text-sm text-gray-500 mt-1">Se muestra como "Modelos: …" y también sirve para el buscador del Área clientes.</p>
</div>

{{-- Videos: cada uno es un archivo subido o un link de YouTube --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Videos</label>
    <p class="text-sm text-gray-500 mb-2">
        Cada video se sube como archivo (MP4, WebM o MOV, hasta 200 MB) <b>o</b> se carga con un link de YouTube, que se ve dentro de la web.
        La miniatura es opcional: si no se carga, se usa la de YouTube o un cuadro del video.
    </p>
    <div id="lista-videos" class="space-y-3" data-siguiente="{{ count($item->videos ?? []) }}">
        @foreach (array_values($item->videos ?? []) as $i => $fila)
            @include('content.admin.partials.producto-cliente-video-fila', ['i' => $i, 'fila' => $fila])
        @endforeach
    </div>

    <template id="lista-videos-template">
        @include('content.admin.partials.producto-cliente-video-fila', ['i' => '__i__', 'fila' => []])
    </template>

    <button type="button" onclick="agregarFila('lista-videos')"
            class="mt-3 border rounded px-4 py-2 bg-white hover:bg-gray-50">
        <i class="fa-solid fa-plus mr-1"></i> Agregar video
    </button>

    <script>
        // Archivo o YouTube: muestra un campo y desactiva el otro (los campos desactivados no se envían)
        function cambiarFuenteVideo(radio) {
            radio.closest('[data-video-fila]').querySelectorAll('[data-fuente]').forEach((bloque) => {
                const activo = bloque.dataset.fuente === radio.value;
                bloque.classList.toggle('hidden', !activo);
                bloque.querySelectorAll('input').forEach((campo) => { campo.disabled = !activo; });
            });
        }
    </script>
</div>

{{-- Descargables --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Descargables</label>
    <p class="text-sm text-gray-500 mb-2">PDF u otro archivo, hasta 20 MB cada uno. El tipo se muestra en gris al lado del nombre.</p>
    <datalist id="tipos-documento">
        @foreach (\App\Models\ProductoCliente::TIPOS_DOCUMENTO as $tipo)
            <option value="{{ $tipo }}">
        @endforeach
    </datalist>
    <div id="lista-documentos" class="space-y-3" data-siguiente="{{ count($item->documentos ?? []) }}">
        @foreach (array_values($item->documentos ?? []) as $i => $fila)
            <div class="fila-lista border rounded p-3 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Nombre</label>
                        <input type="text" name="documentos[{{ $i }}][titulo]" value="{{ $fila['titulo'] ?? '' }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Tipo</label>
                        <input type="text" name="documentos[{{ $i }}][tipo]" value="{{ $fila['tipo'] ?? '' }}" list="tipos-documento" placeholder="Manual de uso" class="{{ $input }}">
                    </div>
                    <div class="campo-archivo">
                        <label class="block text-sm text-gray-600 mb-1">Archivo</label>
                        <input type="hidden" name="documentos[{{ $i }}][archivo_actual]" value="{{ $fila['archivo'] ?? '' }}">
                        @if (!empty($fila['archivo']))
                            <a href="{{ $fila['archivo'] ?? '' }}" target="_blank" class="block text-sm text-blue-600 hover:underline mb-1">Ver actual</a>
                        @endif
                        <input type="file" name="documentos[{{ $i }}][archivo]" class="{{ $input }}">
                    </div>
                </div>
                <button type="button" onclick="quitarFila(this)" class="mt-2 text-sm text-red-600 hover:underline">Quitar</button>
            </div>
        @endforeach
    </div>

    <template id="lista-documentos-template">
        <div class="fila-lista border rounded p-3 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Nombre</label>
                    <input type="text" name="documentos[__i__][titulo]" value="" class="{{ $input }}">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Tipo</label>
                    <input type="text" name="documentos[__i__][tipo]" value="" list="tipos-documento" placeholder="Manual de uso" class="{{ $input }}">
                </div>
                <div class="campo-archivo">
                    <label class="block text-sm text-gray-600 mb-1">Archivo</label>
                    <input type="hidden" name="documentos[__i__][archivo_actual]" value="">
                    <input type="file" name="documentos[__i__][archivo]" class="{{ $input }}">
                </div>
            </div>
            <button type="button" onclick="quitarFila(this)" class="mt-2 text-sm text-red-600 hover:underline">Quitar</button>
        </div>
    </template>

    <button type="button" onclick="agregarFila('lista-documentos')"
            class="mt-3 border rounded px-4 py-2 bg-white hover:bg-gray-50">
        <i class="fa-solid fa-plus mr-1"></i> Agregar descargable
    </button>
</div>
