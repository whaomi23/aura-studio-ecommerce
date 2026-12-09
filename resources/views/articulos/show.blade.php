@extends('layouts.app')

@section('title', $articulo->nombre)
@section('body_class', 'store-body')

@section('content')
<div class="store-wrap">
    <header class="store-nav">
        <a class="store-brand" href="{{ url('/') }}"><strong>VOGUE &amp; THREAD</strong><small>Fashion Boutique</small></a>
        <nav class="store-links">
            <a href="{{ route('tienda') }}">Shop</a>
            <a class="cart-link" href="{{ route('carrito') }}" title="Carrito" aria-label="Carrito">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle><path d="M2 3h3l2.2 11.2A2 2 0 0 0 9.2 16H18a2 2 0 0 0 2-1.6L21.5 8H6"></path></svg>
            </a>
        </nav>
    </header>

    <div class="breadcrumb">Home / Shop / {{ $articulo->nombre }}</div>
    <section class="detail-shell">
        <div class="detail-gallery">
            <div class="detail-thumbs">
                @for($i = 0; $i < 4; $i++)
                    @if($articulo->imagen)
                        <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                    @endif
                @endfor
            </div>
            <div class="detail-main-image">
                @if($articulo->imagen)
                    <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                @else
                    <span>{{ strtoupper(substr($articulo->nombre, 0, 1)) }}</span>
                @endif
            </div>
        </div>
        <div class="detail-info">
            <h1>{{ $articulo->nombre }}</h1>
            <div class="detail-price">${{ number_format($articulo->precio ?? 0, 2) }}</div>
            <div class="stars">★★★★★ <span>4.5 (5 reviews)</span></div>
            <p class="detail-description">Premium {{ strtolower($articulo->categoria) }} crafted for comfort and timeless everyday style.</p>
            <strong>Color</strong>
            <div class="color-dots"><span class="selected" title="{{ $articulo->color }}"></span><span></span><span></span></div>
            <strong>Size</strong>
            <div class="size-options">
                @foreach(['XS','S','M','L','XL'] as $size)
                    <span class="{{ $articulo->talla === $size ? 'selected' : '' }}">{{ $size }}</span>
                @endforeach
            </div>
            <form action="{{ route('carrito.agregar', $articulo) }}" method="POST" class="detail-add">
                @csrf
                <input type="number" name="cantidad" value="1" min="1" max="{{ max(1, $articulo->stock ?? 1) }}" aria-label="Cantidad">
                <button type="submit">Add to bag</button>
            </form>
            <ul class="detail-accordion">
                <li>Size Guide</li>
                <li>Refund &amp; Exchange</li>
                <li>Delivery &amp; Return</li>
                <li>Care &amp; Shipping</li>
            </ul>
        </div>
    </section>
</div>
@endsection
