{{-- Figma: Post Venta B (1:1138) --}}
@extends('layouts.post-venta-formulario', [
    'titulo' => 'Buzón de sugerencias',
    'clave' => 'sugerencias',
    'accion' => route('post-venta.sugerencias.enviar'),
])

@section('campos')
    @include('components.campo-formulario', ['nombre' => 'nombre', 'label' => 'Nombre*', 'placeholder' => 'Juan', 'requerido' => true])
    @include('components.campo-formulario', ['nombre' => 'apellido', 'label' => 'Apellido*', 'placeholder' => 'Perez', 'requerido' => true])
    @include('components.campo-formulario', ['nombre' => 'email', 'label' => 'Email*', 'tipo' => 'email', 'placeholder' => 'Juanperez@gmail.com', 'requerido' => true])
    @include('components.campo-formulario', ['nombre' => 'empresa', 'label' => 'Empresa', 'placeholder' => 'Nombre de la empresa'])
    @include('components.campo-formulario', ['nombre' => 'celular', 'label' => 'Celular', 'tipo' => 'tel', 'placeholder' => '11 1234 5678'])
    @include('components.campo-formulario', ['nombre' => 'equipo', 'label' => '¿Qué equipo ha adquirido?*', 'placeholder' => 'Nombre del equipo', 'requerido' => true])
    @include('components.campo-formulario', ['nombre' => 'comentario', 'label' => 'Agradeceríamos sus comentarios, nos ayudan a mejorar cada día en lo que hacemos*', 'tipo' => 'textarea', 'placeholder' => 'Dejanos un comentario', 'filas' => 7, 'requerido' => true, 'clase' => 'md:col-span-2'])
@endsection

@section('boton', 'Enviar sugerencias')
