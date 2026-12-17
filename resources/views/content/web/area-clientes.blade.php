{{-- Figma: Zona privada (1:739) · Documentación de uso y posventa --}}
@extends('layouts.web', ['header' => 'clientes'])

@section('title', 'Documentación de uso y posventa · Área clientes Dixter')

@php
    $videos = $producto?->videosCargados() ?? [];
    $documentos = $producto?->documentosCargados() ?? [];
@endphp

@section('content')
<div class="mx-auto max-w-[1366px] px-4 pb-[120px] md:px-[71px]">
    {{-- Migas --}}
    <p class="pt-[24px] text-[12px] leading-[1.5]"><a href="{{ route('home') }}" class="font-bold">Inicio</a> &gt; Documentación de uso y posventa</p>

    <h1 class="mt-[40px] text-[34px] font-semibold leading-[1.2] md:mt-[38px] md:text-[48px]">Documentación de uso y posventa</h1>

    @if ($productos->isNotEmpty())
        <div class="mt-[32px] grid grid-cols-1 items-start gap-[24px] lg:mt-[44px] lg:grid-cols-[288px_1fr]">

            {{-- Buscador + líneas de productos --}}
            <aside>
                <label for="buscar-linea" class="sr-only">Buscar línea o modelo</label>
                <div class="relative">
                    <input id="buscar-linea" type="search" placeholder="Buscar línea o modelo" autocomplete="off"
                           class="h-[40px] w-full rounded-[4px] border border-linea bg-white pl-[16px] pr-[40px] text-[14px] placeholder:text-[#6b6e73] focus:border-marca focus:outline-none">
                    <svg class="pointer-events-none absolute right-[14px] top-[11px]" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.25 8.25C14.25 11.5637 11.5637 14.25 8.25 14.25C4.93629 14.25 2.25 11.5637 2.25 8.25C2.25 4.93629 4.93629 2.25 8.25 2.25C11.5637 2.25 14.25 4.93629 14.25 8.25Z" stroke="#6B6E73" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M15.75 15.75L12.525 12.525" stroke="#6B6E73" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <nav class="mt-[16px] overflow-hidden rounded-[6px] border border-linea pb-[8px]" aria-labelledby="titulo-lineas">
                    <button type="button" id="toggle-lineas" aria-expanded="true" aria-controls="lista-lineas"
                            class="mx-[16px] mt-[16px] flex w-[calc(100%-32px)] items-center justify-between border-b border-linea pb-[9px] text-left lg:pointer-events-none">
                        <span id="titulo-lineas" class="text-[20px] font-bold leading-[1.5]">Líneas de productos</span>
                        <svg class="chevron rotate-180 transition-transform lg:hidden" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke="#DEDFE0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul id="lista-lineas" class="pt-[8px]">
                        @foreach ($productos as $item)
                            @php $activo = $producto && $item->id === $producto->id; @endphp
                            <li data-linea="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($item->nombre . ' ' . $item->modelos)) }}">
                                <a href="{{ route('cliente.productos', $item->id) }}"
                                   class="relative block py-[10px] pl-[16px] pr-[12px] text-[16px] leading-[1.5] transition hover:text-marca {{ $activo ? 'bg-[#f6f6f7] font-bold text-marca before:absolute before:inset-y-0 before:left-0 before:w-[3px] before:bg-marca' : '' }}"
                                   @if ($activo) aria-current="page" @endif>
                                    {{ $item->nombre }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p id="sin-lineas" class="hidden px-[16px] py-[10px] text-[14px] text-[#6b6e73]">No encontramos líneas o modelos con ese nombre.</p>
                </nav>
            </aside>

            {{-- Documentación de la línea elegida --}}
            <div class="min-w-0">
                {{-- Foto + datos de la línea --}}
                <div class="grid grid-cols-1 gap-[24px] md:grid-cols-[300px_1fr] md:gap-[32px]">
                    <div class="aspect-square w-full max-w-[300px] overflow-hidden rounded-[4px] border border-linea bg-[#f4f4f4]">
                        @if ($producto->foto)
                            <img src="{{ $producto->foto }}" alt="{{ $producto->nombre }}" class="size-full object-contain">
                        @endif
                    </div>
                    <div class="md:pt-[12px]">
                        <p class="text-[20px] font-bold leading-[1.5] text-marca">Líneas de productos</p>
                        <h2 class="mt-[8px] text-[30px] font-semibold leading-[1.2] md:text-[36px]">{{ $producto->nombre }}</h2>
                        @if ($producto->descripcion)
                            <p class="mt-[20px] text-[16px] leading-[1.5]">{{ $producto->descripcion }}</p>
                        @endif
                        @if ($producto->modelos)
                            <p class="mt-[12px] text-[16px] leading-[1.5]"><b class="font-bold">Modelos:</b> {{ $producto->modelos }}</p>
                        @endif
                    </div>
                </div>

                {{-- Videos --}}
                @if (count($videos))
                    <h2 class="mt-[20px] text-[28px] font-semibold leading-[1.2] md:text-[32px]">Videos</h2>
                    <div class="mt-[20px] grid grid-cols-1 gap-x-[24px] gap-y-[24px] sm:grid-cols-2">
                        @foreach ($videos as $video)
                            {{-- Archivo subido (data-video) o link de YouTube (data-youtube): los dos se ven en el modal, sin salir de la web --}}
                            <button type="button" class="group block text-left"
                                    @if ($video['youtube_id']) data-youtube="{{ $video['youtube_id'] }}" @else data-video="{{ $video['archivo'] }}" @endif>
                                <span class="relative block aspect-[444/250] overflow-hidden rounded-[6px] bg-black">
                                    @if (!empty($video['miniatura']))
                                        <img src="{{ $video['miniatura'] }}" alt="" class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @elseif ($video['youtube_id'])
                                        {{-- Sin miniatura cargada: la de YouTube --}}
                                        <img src="https://i.ytimg.com/vi/{{ $video['youtube_id'] }}/hqdefault.jpg" alt="" loading="lazy" class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        {{-- Sin miniatura cargada: un cuadro del video --}}
                                        <video src="{{ $video['archivo'] }}#t=0.5" preload="metadata" muted playsinline tabindex="-1"
                                               class="pointer-events-none absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105"></video>
                                    @endif
                                    {{-- Botón de reproducir (Figma: rojo 68x48, radio 12) --}}
                                    <span class="absolute left-1/2 top-1/2 flex h-[48px] w-[68px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-[12px] bg-[red] transition-transform group-hover:scale-110">
                                        <svg class="ml-[2px]" width="18" height="20" viewBox="0 0 18 20" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0 0L18 10L0 20V0Z" fill="white"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="mt-[12px] block text-[16px] leading-[1.5]">{{ $video['titulo'] ?: 'Video' }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Descargables --}}
                @if (count($documentos))
                    <h2 class="{{ count($videos) ? 'mt-[24px]' : 'mt-[20px]' }} text-[28px] font-semibold leading-[1.2] md:text-[32px]">Descargables</h2>
                    <p class="mt-[20px] border-b border-linea pb-[8px] text-[12px] font-bold uppercase leading-[1.5] text-[#6b6e73]">Documento</p>
                    <ul>
                        @foreach ($documentos as $documento)
                            <li class="flex flex-wrap items-center gap-x-[24px] gap-y-[4px] border-b border-linea py-[8px] last:pb-[36px] sm:flex-nowrap">
                                <span class="min-w-0 flex-1 basis-full text-[16px] font-bold leading-[1.5] sm:basis-auto">{{ $documento['titulo'] ?: basename($documento['archivo']) }}</span>
                                @if (!empty($documento['tipo']))
                                    <span class="shrink-0 text-[13px] font-semibold leading-[1.5] text-[#6b6e73]">{{ $documento['tipo'] }}</span>
                                @endif
                                <a href="{{ $documento['archivo'] }}" target="_blank" rel="noopener" download
                                   class="ml-auto flex w-[123px] shrink-0 items-center gap-[10px] py-[10px] text-[16px] font-bold leading-[1.5] hover:text-marca">
                                    Descargar
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 15V3M17 10L12 15L7 10M21 15V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V15" stroke="#ABACB0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if (!count($videos) && !count($documentos))
                    <p class="mt-[32px] rounded-[4px] border border-linea bg-gris/5 px-[24px] py-[28px] text-[16px] leading-[1.5]">
                        Pronto vas a encontrar acá los videos y la documentación de esta línea.
                    </p>
                @endif
            </div>
        </div>
    @endif
</div>

{{-- Reproductor de los videos subidos --}}
<div id="modal-video" class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/80 px-4" role="dialog" aria-modal="true" aria-label="Video">
    <div class="relative w-full max-w-[960px]">
        <button type="button" data-cerrar-video class="absolute -top-[40px] right-0 text-[32px] leading-none text-white" aria-label="Cerrar">&times;</button>
        <video id="reproductor-video" class="aspect-video w-full rounded-[4px] bg-black" controls playsinline></video>
        {{-- Videos de YouTube: embebidos (youtube-nocookie), se reproducen acá sin ir a YouTube --}}
        <iframe id="reproductor-youtube" class="hidden aspect-video w-full rounded-[4px] bg-black" title="Video" src="about:blank"
                allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Buscador: filtra las líneas por nombre o modelo (sin acentos ni mayúsculas)
    const buscar = document.getElementById('buscar-linea');
    const normalizar = (t) => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    buscar?.addEventListener('input', () => {
        const q = normalizar(buscar.value);
        let visibles = 0;
        document.querySelectorAll('#lista-lineas [data-linea]').forEach((li) => {
            const coincide = !q || li.dataset.linea.includes(q);
            li.classList.toggle('hidden', !coincide);
            if (coincide) visibles++;
        });
        document.getElementById('sin-lineas').classList.toggle('hidden', visibles > 0);
        // En celular, al buscar se abre el listado
        if (q) abrirLista(true);
    });

    // Plegar / desplegar el listado en celular
    const toggle = document.getElementById('toggle-lineas');
    const lista = document.getElementById('lista-lineas');
    const abrirLista = (abrir) => {
        lista.classList.toggle('hidden', !abrir);
        toggle.setAttribute('aria-expanded', abrir);
        toggle.querySelector('.chevron').classList.toggle('rotate-180', abrir);
    };
    toggle?.addEventListener('click', () => abrirLista(lista.classList.contains('hidden')));
    // En celular arranca plegado para que la documentación quede a la vista
    if (lista && window.matchMedia('(max-width: 1023px)').matches) abrirLista(false);

    // Videos (archivo subido o YouTube): se reproducen en un modal dentro de la web
    const modal = document.getElementById('modal-video');
    const reproductor = document.getElementById('reproductor-video');
    const youtube = document.getElementById('reproductor-youtube');
    const abrirModal = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };
    const cerrar = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        reproductor.pause();
        reproductor.removeAttribute('src');
        reproductor.load();
        youtube.src = 'about:blank'; // corta el audio del video de YouTube
    };

    document.querySelectorAll('[data-video]').forEach((boton) => {
        boton.addEventListener('click', () => {
            youtube.classList.add('hidden');
            reproductor.classList.remove('hidden');
            reproductor.src = boton.dataset.video;
            abrirModal();
            reproductor.play().catch(() => {});
        });
    });

    document.querySelectorAll('[data-youtube]').forEach((boton) => {
        boton.addEventListener('click', () => {
            reproductor.classList.add('hidden');
            youtube.classList.remove('hidden');
            youtube.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(boton.dataset.youtube) + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
            abrirModal();
        });
    });
    modal.addEventListener('click', (e) => { if (e.target === modal || e.target.closest('[data-cerrar-video]')) cerrar(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) cerrar(); });
});
</script>
@endpush
