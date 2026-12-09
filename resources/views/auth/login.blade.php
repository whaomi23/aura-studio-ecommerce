@extends('layouts.app')

@section('title', 'Iniciar sesión · AURA / STUDIO')
@section('body_class', 'store-body')

@section('content')
<main class="login-page">
    <div class="login-photo" style="background-image:url('{{ asset('images/aura-one.webp') }}')" aria-hidden="true"></div>
    <section class="login-visual" aria-label="AURA / STUDIO">
        <a class="login-brand" href="{{ url('/') }}">
            <span class="login-brand-mark" aria-hidden="true">A</span>
            <span><strong>AURA / STUDIO</strong><small>Moda que inspira</small></span>
        </a>
        <div class="login-highlights" aria-label="Ventajas de AURA / STUDIO">
            <div>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1 3-6Z"></path></svg>
                <span>Diseño premium</span>
            </div>
            <div>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"></path><circle cx="7" cy="19" r="2"></circle><circle cx="18" cy="19" r="2"></circle></svg>
                <span>Envíos a todo México</span>
            </div>
            <div>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path><path d="m9 12 2 2 4-4"></path></svg>
                <span>Compra segura</span>
            </div>
        </div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <div class="login-card-mark" aria-hidden="true">A</div>
            <h1>Iniciar sesión en AURA / STUDIO</h1>
            <p class="login-intro">Accede a tu cuenta para continuar</p>

            @if($errors->any())
                <div class="alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="login-form">
                @csrf
                <label class="sr-only" for="login-email">Correo electrónico</label>
                <div class="login-input-wrap">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m4 7 8 6 8-6"></path></svg>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="Correo electrónico" autocomplete="email" required>
                </div>

                <label class="sr-only" for="login-password">Contraseña</label>
                <div class="login-input-wrap">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path></svg>
                    <input id="login-password" type="password" name="password" placeholder="Contraseña" autocomplete="current-password" data-login-password required>
                    <button class="login-password-toggle" type="button" aria-label="Mostrar contraseña" aria-pressed="false" data-login-password-toggle>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>

                <div class="login-options">
                    <label><input type="checkbox" name="remember" value="1"> <span>Recordarme</span></label>
                </div>
                <button type="submit" class="login-submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"></path><path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"></path></svg>
                    Iniciar sesión
                </button>
            </form>

            <p class="login-register">¿No tienes una cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
        </div>
    </section>
</main>
<script>
    (() => {
        const password = document.querySelector('[data-login-password]');
        const toggle = document.querySelector('[data-login-password-toggle]');
        if (!password || !toggle) return;

        toggle.addEventListener('click', () => {
            const showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(showPassword));
            toggle.setAttribute('aria-label', showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    })();
</script>
@endsection
