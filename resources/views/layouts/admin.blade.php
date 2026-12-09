@extends('layouts.app')

@section('title', 'Thread Admin')

@section('content')
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="brand-mark" href="{{ url('/') }}">T</a>
        <nav class="side-nav" aria-label="Navegacion">
            <a href="{{ url('/') }}" title="Tienda">⌂</a>
            <a class="{{ request()->routeIs('articulos.*') ? 'active' : '' }}" href="{{ route('articulos.index') }}" title="Productos">▣</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <div>
                <strong>THREAD ADMIN</strong>
                <small>Inventory &amp; Product Management</small>
            </div>
            <div class="admin-actions">
                <span class="avatar">A</span>
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Cerrar sesión">↪</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" title="Ingresar" aria-label="Ingresar">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c.8-4.3 3.5-7 8-7s7.2 2.7 8 7"></path></svg>
                    </a>
                @endauth
            </div>
        </header>
        @yield('admin')
    </main>
</div>
@endsection
