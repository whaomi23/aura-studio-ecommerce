@php $itemCount = $items->sum('cantidad'); @endphp
<div class="cart-drawer-heading">
    <div>
        <span class="cart-drawer-eyebrow">AURA / STUDIO</span>
        <h2>Tu bolsa <span>{{ $itemCount }} {{ $itemCount === 1 ? 'artículo' : 'artículos' }}</span></h2>
    </div>
    <span class="cart-drawer-secure">COMPRA SEGURA</span>
</div>

@if($items->isEmpty())
    <div class="cart-drawer-empty">
        <div class="cart-empty-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle><path d="M2 3h3l2.2 11.2A2 2 0 0 0 9.2 16H18a2 2 0 0 0 2-1.6L21.5 8H6"></path></svg>
        </div>
        <h3>Tu bolsa está esperando</h3>
        <p>Explora la colección y encuentra tus nuevos esenciales.</p>
        <a href="{{ route('tienda') }}">EXPLORAR LA TIENDA</a>
    </div>
@else
    <div class="cart-drawer-items">
        @foreach($items as $item)
            @php
                $articulo = $item['articulo'];
                $cantidad = (int) $item['cantidad'];
            @endphp
            <article class="cart-drawer-item">
                @if($articulo->imagen)
                    <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                @else
                    <div class="cart-drawer-placeholder">{{ strtoupper(substr($articulo->nombre, 0, 1)) }}</div>
                @endif
                <div class="cart-drawer-product">
                    <div class="cart-drawer-product-top">
                        <div>
                            <strong>{{ $articulo->nombre }}</strong>
                            <small>{{ $articulo->categoria }}</small>
                        </div>
                        <strong class="cart-drawer-price">${{ number_format($articulo->precio * $cantidad, 2) }}</strong>
                    </div>
                    <small class="cart-drawer-variant">{{ $articulo->color ?: 'Color único' }} <span>·</span> Talla {{ $articulo->talla ?: 'Única' }}</small>
                    <div class="cart-drawer-product-bottom">
                        <div class="cart-drawer-quantity" aria-label="Cambiar cantidad">
                            <form action="{{ route('carrito.actualizar', $articulo) }}" method="POST" data-cart-update>
                                @csrf
                                <button type="submit" name="cantidad" value="{{ max(1, $cantidad - 1) }}" aria-label="Reducir cantidad" @disabled($cantidad <= 1)>−</button>
                            </form>
                            <span>{{ $cantidad }}</span>
                            <form action="{{ route('carrito.actualizar', $articulo) }}" method="POST" data-cart-update>
                                @csrf
                                <button type="submit" name="cantidad" value="{{ $cantidad + 1 }}" aria-label="Aumentar cantidad">+</button>
                            </form>
                        </div>
                        <form action="{{ route('carrito.eliminar', $articulo) }}" method="POST" data-cart-update>
                            @csrf
                            @method('DELETE')
                            <button class="cart-drawer-remove" type="submit">Eliminar</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="cart-drawer-summary">
        <div class="cart-drawer-subtotal"><span>Subtotal</span><strong>${{ number_format($total, 2) }}</strong></div>
        <p>Envío e impuestos se calculan al finalizar la compra.</p>
        <a class="cart-drawer-checkout" href="{{ route('carrito') }}">CONTINUAR A MI BOLSA <span aria-hidden="true">→</span></a>
        <button class="cart-drawer-continue" type="button" data-cart-close>Seguir explorando</button>
    </div>
@endif
