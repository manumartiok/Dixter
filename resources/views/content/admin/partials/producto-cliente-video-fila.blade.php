{{--
    Fila de un video del Área clientes: o se sube un archivo o se pega un link de YouTube (nunca los dos).
    La miniatura es opcional en los dos casos.
    Parámetros: $i (índice o '__i__' para el template), $fila (datos guardados, [] si es nueva), $input (clases de los campos)
--}}
@php
    $fuente = \App\Models\ProductoCliente::fuenteDe($fila);
    $esYoutube = $fuente === 'youtube';
    $youtubeId = \App\Models\ProductoCliente::youtubeId($fila['youtube'] ?? null);
@endphp
<div class="fila-lista border rounded p-3 bg-gray-50" data-video-fila>
    <div class="mb-3 flex flex-wrap items-center gap-x-5 gap-y-1 text-sm">
        <span class="text-gray-600">Origen del video:</span>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="radio" name="videos[{{ $i }}][fuente]" value="archivo" @checked(!$esYoutube) onchange="cambiarFuenteVideo(this)"> Subir archivo
        </label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="radio" name="videos[{{ $i }}][fuente]" value="youtube" @checked($esYoutube) onchange="cambiarFuenteVideo(this)"> Link de YouTube
        </label>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div>
            <label class="block text-sm text-gray-600 mb-1">Nombre</label>
            <input type="text" name="videos[{{ $i }}][titulo]" value="{{ $fila['titulo'] ?? '' }}" class="{{ $input }}">
        </div>

        {{-- Archivo de video (se desactiva si se elige YouTube: el archivo anterior se borra al guardar) --}}
        <div class="campo-archivo {{ $esYoutube ? 'hidden' : '' }}" data-fuente="archivo">
            <label class="block text-sm text-gray-600 mb-1">Archivo de video</label>
            <input type="hidden" name="videos[{{ $i }}][archivo_actual]" value="{{ $fila['archivo'] ?? '' }}" @disabled($esYoutube)>
            @if (!empty($fila['archivo']))
                <video src="{{ $fila['archivo'] }}" controls preload="metadata" class="mb-2 w-full max-w-[320px] rounded bg-black"></video>
            @endif
            <input type="file" name="videos[{{ $i }}][archivo]" accept="video/mp4,video/webm,video/quicktime" class="{{ $input }}" @disabled($esYoutube)>
        </div>

        {{-- Link de YouTube (se ve embebido en la web, sin salir a YouTube) --}}
        <div class="{{ $esYoutube ? '' : 'hidden' }}" data-fuente="youtube">
            <label class="block text-sm text-gray-600 mb-1">Link de YouTube</label>
            @if ($youtubeId)
                <img src="https://i.ytimg.com/vi/{{ $youtubeId }}/mqdefault.jpg" alt="" class="mb-2 w-full max-w-[200px] rounded">
            @endif
            <input type="url" name="videos[{{ $i }}][youtube]" value="{{ $fila['youtube'] ?? '' }}"
                   placeholder="https://www.youtube.com/watch?v=..." class="{{ $input }}" @disabled(!$esYoutube)>
        </div>

        <div class="campo-archivo">
            <label class="block text-sm text-gray-600 mb-1">Miniatura (opcional)</label>
            <input type="hidden" name="videos[{{ $i }}][miniatura_actual]" value="{{ $fila['miniatura'] ?? '' }}">
            <img src="{{ $fila['miniatura'] ?? '' }}" alt="" class="vista-previa mb-2 w-full max-w-[200px] rounded {{ empty($fila['miniatura']) ? 'hidden' : '' }}">
            <input type="file" name="videos[{{ $i }}][miniatura]" accept="image/*" onchange="previsualizarImagen(this)" class="{{ $input }}">
        </div>
    </div>
    <button type="button" onclick="quitarFila(this)" class="mt-2 text-sm text-red-600 hover:underline">Quitar</button>
</div>
