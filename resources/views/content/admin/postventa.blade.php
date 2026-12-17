@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')

   {{-- cabezal --}}
    <div>
        <h3 class="text-[20px] font-bold text-gray-500">Post Venta</h3>
        <hr class="mx-6">
    </div>

    {{-- Editor --}}
    <div class="mx-20 pt-6">
        <div class="border border-rounded p-4">
            <div>
                <h3 class="text-[18px] font-semibold text-gray-600">Editar contenido</h3>
            </div>
            <hr class="my-3">

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('adm.postventa-update') }}" enctype="multipart/form-data">
                @csrf

                {{-- Etiqueta --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Etiqueta</label>
                    <input type="text" name="etiqueta" value="{{ old('etiqueta', $item->etiqueta) }}"
                           class="w-full border border-gray-300 rounded px-4 py-2">
                </div>

                {{-- Titulo --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Título</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $item->titulo) }}"
                           class="w-full border border-gray-300 rounded px-4 py-2">
                </div>

                {{-- Tarjetas: texto y orden editables, el destino es fijo --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Tarjetas</label>
                    <p class="text-sm text-gray-500 mb-3">
                        Se muestran en /post-venta y al costado de cada formulario. Cambiá el orden con las flechas.
                        Si dejás un campo vacío se usa el texto original.
                    </p>
                    <div id="tarjetas-postventa" class="space-y-3">
                        @foreach ($item->tarjetasOrdenadas() as $clave => $tarjeta)
                            @php $base = \App\Models\Postventa::TARJETAS[$clave]; @endphp
                            <div class="tarjeta-postventa border rounded p-3 bg-gray-50" data-clave="{{ $clave }}">
                                <input type="hidden" name="tarjetas[{{ $clave }}][orden]" value="{{ $loop->index }}" data-orden>
                                <div class="flex items-center justify-between gap-3 mb-2">
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold text-gray-800" data-posicion>{{ $loop->iteration }}.</span>
                                        Lleva a: {{ $tarjeta['destino'] }}
                                    </p>
                                    <div class="flex gap-1">
                                        <button type="button" onclick="moverTarjeta(this, -1)" class="border rounded px-3 py-1 bg-white hover:bg-gray-100" title="Subir" aria-label="Subir tarjeta"><i class="fa-solid fa-arrow-up"></i></button>
                                        <button type="button" onclick="moverTarjeta(this, 1)" class="border rounded px-3 py-1 bg-white hover:bg-gray-100" title="Bajar" aria-label="Bajar tarjeta"><i class="fa-solid fa-arrow-down"></i></button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-[1fr_2fr_160px] gap-3">
                                    <div>
                                        <label class="block text-sm text-gray-600 mb-1">Título</label>
                                        <input type="text" name="tarjetas[{{ $clave }}][titulo]" maxlength="80"
                                               value="{{ old("tarjetas.$clave.titulo", $item->tarjetas[$clave]['titulo'] ?? '') }}" placeholder="{{ $base['titulo'] }}"
                                               class="w-full border border-gray-300 rounded px-4 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-600 mb-1">Texto</label>
                                        <input type="text" name="tarjetas[{{ $clave }}][texto]" maxlength="255"
                                               value="{{ old("tarjetas.$clave.texto", $item->tarjetas[$clave]['texto'] ?? '') }}" placeholder="{{ $base['texto'] }}"
                                               class="w-full border border-gray-300 rounded px-4 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-600 mb-1">Botón</label>
                                        <input type="text" name="tarjetas[{{ $clave }}][boton]" maxlength="40"
                                               value="{{ old("tarjetas.$clave.boton", $item->tarjetas[$clave]['boton'] ?? '') }}" placeholder="{{ $base['boton'] }}"
                                               class="w-full border border-gray-300 rounded px-4 py-2">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="border rounded p-4 bg-white hover:bg-gray-50 transition-colors">Actualizar</button>
            </form>
        </div>
    </div>

    @include('includes.modulo-scripts')

    <script>
        // Sube o baja una tarjeta y renumera el orden que se guarda
        function moverTarjeta(boton, direccion) {
            const tarjeta = boton.closest('.tarjeta-postventa');
            const vecina = direccion < 0 ? tarjeta.previousElementSibling : tarjeta.nextElementSibling;
            if (!vecina) return;
            direccion < 0 ? vecina.before(tarjeta) : vecina.after(tarjeta);

            document.querySelectorAll('#tarjetas-postventa .tarjeta-postventa').forEach((fila, i) => {
                fila.querySelector('[data-orden]').value = i;
                fila.querySelector('[data-posicion]').textContent = (i + 1) + '.';
            });
        }
    </script>
@endsection
