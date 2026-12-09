@extends('layouts.app')

@section('title', 'AURA / STUDIO · Colección')
@section('body_class', 'store-body')

@section('content')
<div class="store-wrap catalog-page">
    <div class="catalog-announcement">
        <span>ENVÍO GRATUITO EN PEDIDOS SUPERIORES A $150</span>
        <span>15% DE DESCUENTO EN TU PRIMER PEDIDO</span>
    </div>

    <header class="store-nav">
        <a class="store-brand" href="{{ url('/') }}">
            <strong>AURA / STUDIO</strong>
        </a>
        <nav class="store-links">
            <a href="{{ route('tienda') }}">Novedades</a>
            <a href="{{ route('tienda') }}">Mujer</a>
            <a href="{{ route('tienda') }}">Prendas exteriores</a>
            <a href="{{ route('tienda') }}">Colecciones</a>
            <a href="{{ route('tienda') }}">Sostenibilidad</a>
        </nav>
        <div class="store-tools">
            <a href="{{ route('tienda') }}" title="Buscar" aria-label="Buscar">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m16 16 5 5"></path></svg>
            </a>
            <a href="{{ route('login') }}" title="Mi cuenta" aria-label="Mi cuenta">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c.8-4.3 3.5-7 8-7s7.2 2.7 8 7"></path></svg>
            </a>
            <a class="cart-link" href="{{ route('carrito') }}" title="Carrito" aria-label="Carrito">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle><path d="M2 3h3l2.2 11.2A2 2 0 0 0 9.2 16H18a2 2 0 0 0 2-1.6L21.5 8H6"></path></svg>
            </a>
        </div>
    </header>

    <div class="catalog-breadcrumb">
        <div><a href="{{ url('/') }}">Inicio</a> / <a href="{{ route('tienda') }}">Tienda</a> / <span>Catálogo</span></div>
        <span>Mostrando {{ $articulos->count() }} productos</span>
    </div>

    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <div class="shop-shell">
        <aside class="filters-panel">
            <form action="{{ route('tienda') }}" method="GET">
                <div class="filter-heading">
                    <strong>Filtros</strong>
                    <a href="{{ route('tienda') }}">Limpiar todo</a>
                </div>

                <fieldset class="filter-group">
                    <legend>Categorías</legend>
                    @foreach($categorias as $categoria)
                        <label class="check-row">
                            <input type="radio" name="categoria" value="{{ $categoria }}" @checked(request('categoria') === $categoria)>
                            <span>{{ $categoria }}</span>
                        </label>
                    @endforeach
                </fieldset>

                <fieldset class="filter-group">
                    <legend>Talla</legend>
                    <div class="size-options">
                        @foreach($tallas as $talla)
                            <label>
                                <input type="radio" name="talla" value="{{ $talla }}" @checked(request('talla') === $talla)>
                                <span>{{ $talla }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="filter-group">
                    <legend>Color</legend>
                    <div class="color-options">
                        @foreach($colores as $color)
                            <label title="{{ $color }}">
                                <input type="radio" name="color" value="{{ $color }}" @checked(request('color') === $color)>
                                <span class="color-dot" style="background: {{ $color }}"></span>
                                <small>{{ $color }}</small>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="filter-group">
                    <legend>Material</legend>
                    <label class="check-row"><input type="checkbox"> <span>Lana orgánica</span></label>
                    <label class="check-row"><input type="checkbox"> <span>Cachemira</span></label>
                    <label class="check-row"><input type="checkbox"> <span>Algodón reciclado</span></label>
                </fieldset>

                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <button type="submit" class="btn-dark filter-submit">Aplicar filtros</button>
            </form>
        </aside>

        <main class="catalog-panel">
            <div class="section-head catalog-heading">
                <h2>{{ request('categoria') ?: 'Prendas exteriores y esenciales' }}</h2>
                <form action="{{ route('tienda') }}" method="GET">
                    @foreach(request()->except('sort') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" aria-label="Ordenar productos">
                        <option value="">Ordenar: Destacados</option>
                        <option value="precio" @selected(request('sort') === 'precio')>Precio</option>
                        <option value="nombre" @selected(request('sort') === 'nombre')>Nombre</option>
                    </select>
                </form>
            </div>

            @if(request('categoria') || request('talla') || request('color'))
                <div class="active-filters">
                    @foreach(['categoria', 'talla', 'color'] as $filter)
                        @if(request($filter))
                            <a href="{{ route('tienda', request()->except($filter)) }}">{{ request($filter) }} <span>×</span></a>
                        @endif
                    @endforeach
                </div>
            @endif

            <section class="product-grid catalog-grid">
                @forelse($articulos as $articulo)
                    <article class="product-card catalog-card">
                        <a href="{{ route('articulos.show', $articulo) }}">
                            <div class="thumb">
                                @if($articulo->imagen)
                                    <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                                @else
                                    @php
                                        $testImages = [
                                            'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1548624149-fab0578d2138?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1548883354-94bcfe321cbb?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1559697242-a465f2578a1b?auto=format&fit=crop&w=900&q=85',
                                            'https://images.unsplash.com/photo-1544022613-e87ca75a784a?auto=format&fit=crop&w=900&q=85',
                                        ];
                                        $testImage = $testImages[$loop->index % count($testImages)];
                                    @endphp
                                    <img src="{{ $testImage }}" alt="{{ $articulo->nombre }}">
                                @endif
                                @if($loop->first)<span class="product-badge">Novedad</span>@endif
                                @if(($articulo->stock ?? 0) > 0 && $articulo->stock < 5)<span class="product-badge stock-badge">Últimas unidades</span>@endif
                                <span class="favorite"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21S3 16 3 9a5 5 0 0 1 9-3 5 5 0 0 1 9 3c0 7-9 12-9 12Z"></path></svg></span>
                            </div>
                            <h3>{{ $articulo->nombre }}</h3>
                        </a>
                        <div class="catalog-rating"><span>★★★★★</span> <small>(54)</small></div>
                        <div class="catalog-price">${{ number_format($articulo->precio ?? 0, 2) }}</div>
                        <button class="quick-add" type="button"
                            data-product-trigger
                            data-name="{{ $articulo->nombre }}"
                            data-category="{{ $articulo->categoria }}"
                            data-price="${{ number_format($articulo->precio ?? 0, 2) }}"
                            data-color="{{ $articulo->color }}"
                            data-size="{{ $articulo->talla }}"
                            data-stock="{{ max(1, $articulo->stock ?? 1) }}"
                            data-action="{{ route('carrito.agregar', $articulo) }}"
                            data-image="{{ $articulo->imagen ? Storage::url($articulo->imagen) : '' }}">
                            Ver producto
                        </button>
                    </article>
                @empty
                    <p class="catalog-empty">No hay productos con estos filtros.</p>
                @endforelse
            </section>

            @if($articulos->count())
                <nav class="catalog-pagination" aria-label="Paginación">
                    <span class="page-arrow disabled">‹ Anterior</span>
                    <a class="active" href="{{ route('tienda') }}">1</a>
                    <a href="{{ route('tienda', array_merge(request()->all(), ['page' => 2])) }}">2</a>
                    <span class="page-arrow">Siguiente ›</span>
                </nav>
            @endif
        </main>
    </div>
</div>
@endsection
