@extends('layouts.app')

@section('title', 'AURA / STUDIO')
@section('body_class', 'store-body')

@section('content')
<div class="store-wrap landing-page">
    <div class="landing-announcement">
        <span>ENVÍO GRATIS EN COMPRAS MAYORES A $999 MXN</span>
        <i aria-hidden="true">·</i>
        <span>DEVOLUCIONES FÁCILES</span>
    </div>

    <header class="store-nav">
        <a class="store-brand" href="{{ url('/') }}">
            <span class="store-brand-mark" aria-hidden="true">A</span>
            <span><strong>AURA / STUDIO</strong><small>Moda que inspira</small></span>
        </a>
        <nav class="store-links" aria-label="Navegación principal">
            <a class="active" href="{{ url('/') }}">Inicio</a>
            <a href="{{ route('tienda') }}">Mujer</a>
            <a href="{{ route('tienda') }}">Hombre</a>
            <a href="{{ route('tienda') }}">Colecciones</a>
            <a href="{{ route('tienda') }}">Accesorios</a>
            <a href="{{ url('/') }}#editorial">Sobre nosotros</a>
        </nav>
        <div class="store-tools">
            <form class="store-search" action="{{ route('tienda') }}" method="GET" role="search">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar productos..." aria-label="Buscar productos">
                <button type="submit" aria-label="Buscar"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m16 16 5 5"></path></svg></button>
            </form>
            <a href="{{ route('login') }}" title="Mi cuenta" aria-label="Mi cuenta"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c.8-4.3 3.5-7 8-7s7.2 2.7 8 7"></path></svg></a>
            <a class="cart-link" href="{{ route('carrito') }}" title="Carrito" aria-label="Carrito">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle><path d="M2 3h3l2.2 11.2A2 2 0 0 0 9.2 16H18a2 2 0 0 0 2-1.6L21.5 8H6"></path></svg>
                <span class="landing-cart-count">{{ collect(session('cart', []))->sum('cantidad') }}</span>
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    @php
        $heroSlides = [
            ['image' => 'aura-one.webp', 'alt' => 'Look urbano AURA / STUDIO en la ciudad', 'collection' => 'COLECCIÓN 01'],
            ['image' => 'aura-two.webp', 'alt' => 'Look de verano AURA / STUDIO junto al mar', 'collection' => 'COLECCIÓN 02'],
            ['image' => 'aura-three.webp', 'alt' => 'Look elegante AURA / STUDIO en la ciudad', 'collection' => 'COLECCIÓN 03'],
            ['image' => 'aura-four.webp', 'alt' => 'Look outdoor AURA / STUDIO en la montaña', 'collection' => 'COLECCIÓN 04'],
        ];
    @endphp
    <section class="landing-hero" data-hero-carousel aria-label="Colecciones destacadas">
        <div class="landing-hero-slides">
            @foreach($heroSlides as $slide)
                <img
                    class="{{ $loop->first ? 'is-active' : '' }}"
                    src="{{ asset('images/' . $slide['image']) }}"
                    alt="{{ $slide['alt'] }}"
                    data-hero-slide
                    data-collection="{{ $slide['collection'] }}"
                    aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                    @if($loop->first) fetchpriority="high" @endif
                >
            @endforeach
        </div>
        <div class="landing-hero-copy">
            <span class="hero-kicker">NUEVA COLECCIÓN</span>
            <h1>Esenciales<br>elevados</h1>
            <p>Prendas elegantes, versátiles y con carácter para cada ocasión.</p>
            <div class="hero-actions">
                <a class="btn-light" href="{{ route('tienda') }}">♧ &nbsp; Comprar ahora <span>→</span></a>
                <a class="btn-outline" href="{{ route('tienda') }}">◉ &nbsp; Ver catálogo</a>
            </div>
        </div>
        <div class="hero-dots" role="group" aria-label="Seleccionar colección">
            @foreach($heroSlides as $slide)
                <button type="button" class="{{ $loop->first ? 'active' : '' }}" data-hero-dot="{{ $loop->index }}" aria-label="Mostrar {{ $slide['collection'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
        <div class="hero-arrows">
            <button type="button" data-hero-prev aria-label="Colección anterior">‹</button>
            <button type="button" data-hero-next aria-label="Siguiente colección">›</button>
        </div>
    </section>

    <div class="landing-section-heading">
        <h2>Compra por categoría</h2>
        <p>Descubre nuestras categorías y encuentra tu estilo</p>
    </div>

    <section class="landing-categories">
        <a href="{{ route('tienda') }}" style="background-image:linear-gradient(0deg,rgba(0,0,0,.65),transparent 65%),url('https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=700&q=85')"><span>Prendas exteriores<small>Explorar →</small></span></a>
        <a href="{{ route('tienda') }}" style="background-image:linear-gradient(0deg,rgba(0,0,0,.65),transparent 65%),url('https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=700&q=85')"><span>Jerséis y tejidos<small>Explorar →</small></span></a>
        <a href="{{ route('tienda') }}" style="background-image:linear-gradient(0deg,rgba(0,0,0,.65),transparent 65%),url('https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=700&q=85')"><span>Vaqueros<small>Explorar →</small></span></a>
        <a href="{{ route('tienda') }}" style="background-image:linear-gradient(0deg,rgba(0,0,0,.65),transparent 65%),url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=700&q=85')"><span>Accesorios<small>Explorar →</small></span></a>
    </section>

    <div class="landing-products-heading">
        <h2>NOVEDADES</h2>
        <a href="{{ route('tienda') }}">Ver todas <span>→</span></a>
    </div>

    @if($articulos->isEmpty())
        <p class="landing-empty">No hay productos todavía. Agrégalos desde el panel admin.</p>
    @else
    <section class="landing-products">
        @foreach($articulos as $articulo)
            <article class="landing-product">
                <button class="landing-product-trigger" type="button"
                    data-product-trigger
                    data-name="{{ $articulo->nombre }}"
                    data-category="{{ $articulo->categoria }}"
                    data-price="${{ number_format($articulo->precio ?? 0, 2) }}"
                    data-color="{{ $articulo->color }}"
                    data-size="{{ $articulo->talla }}"
                    data-stock="{{ max(1, $articulo->stock ?? 1) }}"
                    data-action="{{ route('carrito.agregar', $articulo) }}"
                    data-image="{{ $articulo->imagen ? Storage::url($articulo->imagen) : '' }}"
                    aria-label="Ver detalles de {{ $articulo->nombre }}">
                    <div class="landing-thumb">
                        @if($articulo->imagen)
                            <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                        @else
                            <span class="landing-product-letter">{{ strtoupper(substr($articulo->nombre, 0, 1)) }}</span>
                        @endif
                        @if($loop->first)<span class="landing-product-badge">Nuevo</span>@endif
                        <div class="product-icons"><span aria-hidden="true">♡</span></div>
                        <span class="landing-quick-view">VER PRODUCTO</span>
                    </div>
                    <h3>{{ $articulo->nombre }}</h3>
                    <p>{{ $articulo->categoria }}</p>
                    <div class="landing-price"><strong>${{ number_format($articulo->precio ?? 0, 2) }} MXN</strong><span>★ 4.9</span></div>
                </button>
            </article>
        @endforeach
        <article class="landing-promo-card">
            <div>
                <span>ELIGE TU ESTILO</span>
                <h3>Prendas para<br>todos tus días</h3>
                <a href="{{ route('tienda') }}">Comprar ahora <span>→</span></a>
            </div>
        </article>
    </section>
    @endif

    <section class="landing-editorial" id="editorial">
        <div class="editorial-image" data-editorial-image role="img" aria-label="Imagen de la colección 01 de AURA / STUDIO">
            <span class="editorial-image-note">AURA / STUDIO <i>—</i> <span data-active-collection>COLECCIÓN 01</span></span>
        </div>
        <div class="editorial-copy">
            <span class="editorial-kicker">MENOS, PERO MEJOR</span>
            <h2>Vestir bien.<br><em>Elegir mejor.</em></h2>
            <p>Diseñamos esenciales para acompañarte temporada tras temporada: siluetas atemporales, materiales agradables y detalles que se sienten.</p>
            <a href="{{ route('tienda') }}">DESCUBRE LA COLECCIÓN <span aria-hidden="true">→</span></a>
            <small class="editorial-footnote">HECHO PARA DURAR, PENSADO PARA TI.</small>
        </div>
    </section>

    <section class="service-strip">
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"></path><circle cx="7" cy="19" r="2"></circle><circle cx="18" cy="19" r="2"></circle></svg><span>Envío gratis<small>en compras mayores a $999 MXN</small></span></div>
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path><path d="m9 12 2 2 4-4"></path></svg><span>Compra segura<small>Tus datos protegidos</small></span></div>
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 1 0-2.3 5.7"></path><path d="M20 4v7h-7"></path></svg><span>Devoluciones fáciles<small>Hasta 30 días</small></span></div>
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13v-2a8 8 0 0 1 16 0v2"></path><path d="M4 13h3v6H5a2 2 0 0 1-2-2v-2a2 2 0 0 1 1-2Zm16 0h-3v6h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-1-2ZM17 20c-1 1-2 1-4 1"></path></svg><span>Estamos para ayudarte<small>Atención personalizada</small></span></div>
    </section>

    <section class="landing-community">
        <div class="landing-community-copy">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m3 6 9 7 9-7"></path></svg>
            <div><strong>Únete a nuestra comunidad</strong><span>Recibe novedades y las últimas tendencias.</span></div>
        </div>
        <form action="{{ route('newsletter') }}" method="POST">
            @csrf
            <input type="email" name="email" required placeholder="Tu correo electrónico" aria-label="Tu correo electrónico">
            <button type="submit">Suscribirme <span>→</span></button>
        </form>
    </section>
</div>

<footer class="landing-footer">
    <div class="landing-footer-main">
        <div class="landing-footer-brand">
            <a href="{{ url('/') }}" class="footer-brand-name">AURA <span>/</span> STUDIO</a>
            <p>Esenciales contemporáneos para vestir a tu manera, todos los días.</p>
        </div>
        <nav class="landing-footer-column" aria-label="Explorar">
            <h2>EXPLORAR</h2>
            <a href="{{ route('tienda') }}">Novedades</a>
            <a href="{{ route('tienda') }}">Toda la colección</a>
        </nav>
        <nav class="landing-footer-column" aria-label="Tu cuenta">
            <h2>MI CUENTA</h2>
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Crear cuenta</a>
        </nav>
        <nav class="landing-footer-column" aria-label="Atención">
            <h2>LA TIENDA</h2>
            <a href="{{ route('carrito') }}">Ver mi bolsa</a>
            <a href="{{ route('tienda') }}">Seguir comprando</a>
        </nav>
    </div>
    <div class="landing-footer-bottom">
        <span>© {{ date('Y') }} AURA / STUDIO. TODOS LOS DERECHOS RESERVADOS.</span>
        <a href="{{ route('tienda') }}">HECHO PARA DURAR.</a>
    </div>
</footer>
<script>
    (() => {
        const carousel = document.querySelector('[data-hero-carousel]');
        if (!carousel) return;

        const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-hero-dot]'));
        const editorialImage = document.querySelector('[data-editorial-image]');
        const collectionLabel = document.querySelector('[data-active-collection]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let currentIndex = 0;
        let timer = null;

        const showSlide = (index) => {
            currentIndex = (index + slides.length) % slides.length;
            const activeSlide = slides[currentIndex];

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === currentIndex;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
            });
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === currentIndex;
                dot.classList.toggle('active', isActive);
                dot.setAttribute('aria-pressed', String(isActive));
            });

            if (collectionLabel) collectionLabel.textContent = activeSlide.dataset.collection;
            if (editorialImage) {
                editorialImage.style.backgroundImage = `linear-gradient(0deg, rgba(0,0,0,.32), transparent 34%), url("${activeSlide.src}")`;
                editorialImage.setAttribute('aria-label', `Imagen de ${activeSlide.dataset.collection} de AURA / STUDIO`);
            }
        };

        const stopAutoPlay = () => {
            if (timer) window.clearInterval(timer);
            timer = null;
        };
        const startAutoPlay = () => {
            stopAutoPlay();
            if (!reducedMotion) timer = window.setInterval(() => showSlide(currentIndex + 1), 5500);
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                showSlide(Number(dot.dataset.heroDot));
                startAutoPlay();
            });
        });
        carousel.querySelector('[data-hero-prev]').addEventListener('click', () => {
            showSlide(currentIndex - 1);
            startAutoPlay();
        });
        carousel.querySelector('[data-hero-next]').addEventListener('click', () => {
            showSlide(currentIndex + 1);
            startAutoPlay();
        });
        carousel.addEventListener('mouseenter', stopAutoPlay);
        carousel.addEventListener('mouseleave', startAutoPlay);
        carousel.addEventListener('focusin', stopAutoPlay);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) startAutoPlay();
        });
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) stopAutoPlay();
            else startAutoPlay();
        });

        showSlide(0);
        startAutoPlay();
    })();
</script>
@endsection
