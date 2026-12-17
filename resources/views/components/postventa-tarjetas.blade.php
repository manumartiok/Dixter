{{--
    Tarjetas de Post Venta (Figma: Component 1/3/4/5). El texto y el orden se editan en el admin (Post Venta > Contenido).
    $excluir: clave de la página actual (no se muestra)   $vertical: true en las subpáginas (columna derecha)
--}}
@php
    // El destino de cada tarjeta es fijo
    $urls = [
        'registro' => route('post-venta.registro'),
        'clientes' => auth('cliente')->check() ? route('cliente.productos') : null, // sin sesión abre el modal de ingreso
        'sugerencias' => route('post-venta.sugerencias'),
        'arrepentimiento' => route('post-venta.arrepentimiento'),
    ];
    $tarjetas = \App\Models\Postventa::tarjetasDelSitio();
    unset($tarjetas[$excluir ?? '']);
@endphp

<div class="{{ !empty($vertical) ? 'flex flex-col gap-[34px]' : 'grid grid-cols-1 gap-[24px] sm:grid-cols-2 lg:grid-cols-4' }}">
    @foreach ($tarjetas as $clave => $tarjeta)
        @php
            $url = $urls[$clave];
            $etiquetaTag = $url ? 'a' : 'button';
        @endphp
        <{{ $etiquetaTag }} @if ($url) href="{{ $url }}" @else type="button" data-abrir-modal-clientes @endif
            class="group flex min-h-[187px] flex-col border-t-[3px] border-linea pt-[23px] text-left transition hover:border-marca">
            <span class="text-[24px] font-semibold leading-[1.2] {{ $clave === 'arrepentimiento' ? 'tracking-[-0.72px]' : '' }}">{{ $tarjeta['titulo'] }}</span>
            <span class="mt-[20px] text-[16px] leading-[1.5]">{{ $tarjeta['texto'] }}</span>
            <span class="mt-auto flex items-center gap-[10px] pt-[16px] text-[16px] font-bold leading-[1.5]">
                {{ $tarjeta['boton'] }}
                <img src="{{ asset('assets/img/dixter/icon-move-right.svg') }}" alt="" width="24" height="24" class="transition-transform group-hover:translate-x-1">
            </span>
        </{{ $etiquetaTag }}>
    @endforeach
</div>
