@extends('layouts.app')

@section('title', 'Página no encontrada · AURA / STUDIO')
@section('body_class', 'store-body')

@section('content')
<main class="not-found-page">
    <a class="not-found-brand" href="{{ url('/') }}">AURA <span>/</span> STUDIO</a>
    <section class="not-found-card" aria-labelledby="not-found-title">
        <div class="not-found-copy">
            <span class="not-found-code">COLECCIÓN NO ENCONTRADA · 404</span>
            <h1 id="not-found-title">¿Crees que esta página existe?</h1>
            <p>No la encontramos en nuestra colección. Quizá sí encuentres esa prenda especial en las novedades de AURA / STUDIO.</p>
            <div class="not-found-actions">
                <a class="not-found-primary" href="{{ route('tienda') }}">VER PRENDAS Y NOVEDADES <span aria-hidden="true">→</span></a>
                <a class="not-found-secondary" href="{{ url('/') }}">Volver al inicio</a>
            </div>
            <span class="not-found-caption">AURA / STUDIO · TU PRÓXIMA PRENDA FAVORITA TE ESPERA</span>
        </div>
        <div class="not-found-image" role="img" aria-label="Mujeres explorando una colección de ropa"></div>
    </section>
</main>
@endsection
