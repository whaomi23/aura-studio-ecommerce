<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vogue & Thread')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="@yield('body_class')">
    <div class="aura-splash" data-aura-splash hidden aria-hidden="true">
        <div class="aura-splash-content" role="status" aria-label="Bienvenido a AURA / STUDIO">
            <span class="aura-splash-mark" aria-hidden="true">A</span>
            <span class="aura-splash-welcome">BIENVENIDO A</span>
            <span class="aura-splash-name">AURA <i>/</i> STUDIO</span>
            <span class="aura-splash-tagline">MODA QUE INSPIRA</span>
            <span class="aura-splash-progress" aria-hidden="true"><i></i></span>
            <span class="aura-splash-edition">DISEÑO · DETALLE · ACTITUD</span>
        </div>
        <button class="aura-splash-skip" type="button" data-aura-splash-skip>
            Saltar introducción <span aria-hidden="true">→</span>
        </button>
    </div>
    @yield('content')
    <div class="cart-drawer-backdrop" data-cart-backdrop hidden></div>
    <aside class="cart-drawer" data-cart-drawer role="dialog" aria-modal="true" aria-label="Tu bolsa de compras" aria-hidden="true" data-content-url="{{ route('carrito.contenido') }}">
        <button class="cart-drawer-close" type="button" aria-label="Cerrar carrito" data-cart-close>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
        </button>
        <div class="cart-drawer-content" data-cart-content aria-live="polite">
            <p class="cart-drawer-loading">Cargando tu bolsa...</p>
        </div>
    </aside>
    <div class="product-panel-backdrop" data-product-backdrop hidden></div>
    <aside class="product-panel" data-product-panel role="dialog" aria-modal="true" aria-label="Detalles del producto" aria-hidden="true">
        <button class="product-panel-close" type="button" aria-label="Cerrar detalles" data-product-close>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
        </button>
        <div class="product-panel-image">
            <img data-product-image src="" alt="">
        </div>
        <div class="product-panel-info">
            <p data-product-category></p>
            <h2 data-product-name></h2>
            <strong data-product-price></strong>
            <div class="product-panel-meta">
                <div><span>Color</span><b data-product-color></b></div>
                <div><span>Talla</span><b data-product-size></b></div>
            </div>
            <form class="product-panel-form" data-product-form method="POST">
                @csrf
                <label for="product-panel-quantity">Cantidad</label>
                <div>
                    <input id="product-panel-quantity" type="number" name="cantidad" value="1" min="1" data-product-quantity>
                    <button type="submit">Añadir a la bolsa</button>
                </div>
            </form>
        </div>
    </aside>
    <script>
        (() => {
            const splash = document.querySelector('[data-aura-splash]');
            if (!splash) return;

            const sessionKey = 'auraSplashSeenV2';
            if (window.sessionStorage.getItem(sessionKey) === 'true') return;
            window.sessionStorage.setItem(sessionKey, 'true');

            const skipButton = splash.querySelector('[data-aura-splash-skip]');
            let closeTimer;

            const closeSplash = () => {
                if (splash.classList.contains('is-leaving')) return;
                window.clearTimeout(closeTimer);
                splash.classList.remove('is-visible');
                splash.classList.add('is-leaving');
                splash.setAttribute('aria-hidden', 'true');
                document.documentElement.classList.remove('aura-splash-open');
                window.setTimeout(() => splash.remove(), 550);
            };

            splash.hidden = false;
            splash.setAttribute('aria-hidden', 'false');
            document.documentElement.classList.add('aura-splash-open');
            window.requestAnimationFrame(() => splash.classList.add('is-visible'));
            skipButton.addEventListener('click', closeSplash);
            closeTimer = window.setTimeout(closeSplash, 3000);
        })();

        (() => {
            const drawer = document.querySelector('[data-cart-drawer]');
            const backdrop = document.querySelector('[data-cart-backdrop]');
            const content = document.querySelector('[data-cart-content]');
            let lastFocusedElement = null;

            const closeDrawer = () => {
                drawer.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                drawer.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('cart-drawer-open');
                window.setTimeout(() => { backdrop.hidden = true; }, 220);
                if (lastFocusedElement) lastFocusedElement.focus();
            };

            const refreshCart = async () => {
                const response = await fetch(drawer.dataset.contentUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error('No se pudo actualizar la bolsa.');
                content.innerHTML = await response.text();
            };

            document.querySelectorAll('a.cart-link').forEach((link) => {
                link.addEventListener('click', async (event) => {
                    event.preventDefault();
                    lastFocusedElement = link;
                    backdrop.hidden = false;
                    drawer.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('cart-drawer-open');
                    requestAnimationFrame(() => {
                        backdrop.classList.add('is-visible');
                        drawer.classList.add('is-open');
                    });
                    content.innerHTML = '<p class="cart-drawer-loading">Cargando tu bolsa...</p>';
                    drawer.querySelector('.cart-drawer-close').focus();

                    try {
                        await refreshCart();
                    } catch (error) {
                        content.innerHTML = '<p class="cart-drawer-error">No se pudo cargar tu bolsa. <a href="{{ route('carrito') }}">Abrir carrito</a></p>';
                    }
                });
            });

            drawer.addEventListener('submit', async (event) => {
                const form = event.target.closest('[data-cart-update]');
                if (!form) return;
                event.preventDefault();
                const submitter = event.submitter;
                if (submitter) submitter.disabled = true;
                const formData = new FormData(form);
                if (submitter && submitter.name) formData.append(submitter.name, submitter.value);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    });
                    if (!response.ok) throw new Error('No se pudo actualizar la bolsa.');
                    await refreshCart();
                } catch (error) {
                    console.error('Error al actualizar la bolsa:', error);
                    const message = document.createElement('p');
                    message.className = 'cart-drawer-error';
                    message.setAttribute('role', 'alert');
                    message.textContent = 'No se pudo actualizar la bolsa. Inténtalo de nuevo.';
                    content.prepend(message);
                    if (submitter) submitter.disabled = false;
                }
            });

            drawer.addEventListener('click', (event) => {
                if (event.target.closest('[data-cart-close]')) closeDrawer();
            });
            backdrop.addEventListener('click', closeDrawer);
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer();
            });
        })();

        (() => {
            const panel = document.querySelector('[data-product-panel]');
            const backdrop = document.querySelector('[data-product-backdrop]');
            const image = panel.querySelector('[data-product-image]');
            const name = panel.querySelector('[data-product-name]');
            const category = panel.querySelector('[data-product-category]');
            const price = panel.querySelector('[data-product-price]');
            const color = panel.querySelector('[data-product-color]');
            const size = panel.querySelector('[data-product-size]');
            const form = panel.querySelector('[data-product-form]');
            const quantity = panel.querySelector('[data-product-quantity]');
            let lastTrigger = null;

            const closePanel = () => {
                panel.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                panel.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('product-panel-open');
                window.setTimeout(() => { backdrop.hidden = true; }, 220);
                if (lastTrigger) lastTrigger.focus();
            };

            document.querySelectorAll('[data-product-trigger]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    lastTrigger = trigger;
                    name.textContent = trigger.dataset.name || '';
                    category.textContent = trigger.dataset.category || 'Colección';
                    price.textContent = trigger.dataset.price || '';
                    color.textContent = trigger.dataset.color || 'Único';
                    size.textContent = trigger.dataset.size || 'Única';
                    form.action = trigger.dataset.action || '';
                    quantity.max = trigger.dataset.stock || '99';

                    if (trigger.dataset.image) {
                        image.hidden = false;
                        image.src = trigger.dataset.image;
                        image.alt = trigger.dataset.name || 'Producto';
                    } else {
                        image.hidden = true;
                        image.removeAttribute('src');
                        image.alt = '';
                    }

                    backdrop.hidden = false;
                    panel.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('product-panel-open');
                    requestAnimationFrame(() => {
                        backdrop.classList.add('is-visible');
                        panel.classList.add('is-open');
                    });
                    panel.querySelector('[data-product-close]').focus();
                });
            });

            panel.querySelector('[data-product-close]').addEventListener('click', closePanel);
            backdrop.addEventListener('click', closePanel);
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && panel.classList.contains('is-open')) closePanel();
            });
        })();
    </script>
</body>
</html>
