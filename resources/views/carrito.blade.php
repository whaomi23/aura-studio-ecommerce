@extends('layouts.app')

@section('title', 'Shopping Bag')
@section('body_class', 'store-body')

@section('content')
<div class="store-wrap">
    <header class="store-nav">
        <a class="store-brand" href="{{ url('/') }}"><strong>VOGUE &amp; THREAD</strong><small>Fashion Boutique</small></a>
        <nav class="store-links"><a href="{{ route('tienda') }}">Continue shopping</a></nav>
    </header>

    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <section class="cart-shell">
        <div class="cart-items">
            <h1>Your Bag</h1>
            @forelse($items as $item)
                @php $articulo = $item['articulo']; @endphp
                <article class="cart-item">
                    @if($articulo->imagen)
                        <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                    @endif
                    <div>
                        <strong>{{ $articulo->nombre }}</strong>
                        <small>{{ $articulo->color }} · {{ $articulo->talla }}</small>
                        <form action="{{ route('carrito.actualizar', $articulo) }}" method="POST" class="cart-quantity">
                            @csrf
                            <button type="submit" name="cantidad" value="{{ max(1, $item['cantidad'] - 1) }}">−</button>
                            <span>{{ $item['cantidad'] }}</span>
                            <button type="submit" name="cantidad" value="{{ $item['cantidad'] + 1 }}">+</button>
                        </form>
                    </div>
                    <div class="cart-item-actions">
                        <strong>${{ number_format($articulo->precio * $item['cantidad'], 2) }}</strong>
                        <form action="{{ route('carrito.eliminar', $articulo) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit">Remove</button>
                        </form>
                    </div>
                </article>
            @empty
                <p>Tu bolsa está vacía.</p>
            @endforelse
        </div>

        <aside class="checkout-panel">
            <h2>Checkout</h2>
            <div class="subtotal"><span>Subtotal</span><strong>${{ number_format($total, 2) }}</strong></div>
            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <input name="nombre" required placeholder="Full name">
                <input name="email" type="email" required placeholder="Email address">
                <input name="direccion" required placeholder="Shipping address">
                <button type="submit" @disabled($items->isEmpty())>Proceed to checkout</button>
            </form>
        </aside>
    </section>
</div>
@endsection
