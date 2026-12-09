<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticuloController;
use App\Models\Articulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::get('/', function () {
    $articulos = Articulo::latest()->take(4)->get();
    return view('welcome', compact('articulos'));
});

Route::get('/aura_studio', function () {
    $query = Articulo::query();

    $search = request('q');
    if (is_string($search) && trim($search) !== '') {
        $search = trim($search);
        $query->where(function ($query) use ($search) {
            $query->where('nombre', 'like', '%' . $search . '%')
                ->orWhere('categoria', 'like', '%' . $search . '%');
        });
    }

    if (request()->filled('categoria')) {
        $query->where('categoria', request('categoria'));
    }
    if (request()->filled('color')) {
        $query->where('color', request('color'));
    }
    if (request()->filled('talla')) {
        $query->where('talla', request('talla'));
    }
    if (request('sort') === 'nombre') {
        $query->orderBy('nombre');
    } elseif (request('sort') === 'precio') {
        $query->orderBy('precio');
    } else {
        $query->latest();
    }

    $articulos = $query->get();
    $categorias = Articulo::distinct()->whereNotNull('categoria')->pluck('categoria');
    $colores = Articulo::distinct()->whereNotNull('color')->pluck('color');
    $tallas = Articulo::distinct()->whereNotNull('talla')->pluck('talla');

    return view('tienda', compact('articulos', 'categorias', 'colores', 'tallas'));
})->name('tienda');

Route::get('/tienda', fn () => redirect()->route('tienda'));

 $cartSummary = function () {
    $cart = session('cart', []);
    $items = collect($cart)->map(function ($item) {
        $articulo = Articulo::find($item['id']);
        return $articulo ? [
            'articulo' => $articulo,
            'cantidad' => $item['cantidad'],
        ] : null;
    })->filter();
    $total = $items->sum(fn ($item) => (float) $item['articulo']->precio * $item['cantidad']);
    return compact('items', 'total');
};

Route::get('/carrito', function () use ($cartSummary) {
    return view('carrito', $cartSummary());
})->name('carrito');

Route::get('/carrito/contenido', function () use ($cartSummary) {
    return view('partials.cart-drawer-content', $cartSummary());
})->name('carrito.contenido');

Route::post('/carrito/agregar/{articulo}', function (Articulo $articulo, Request $request) {
    $cart = session('cart', []);
    $cantidad = max(1, (int) $request->input('cantidad', 1));
    $exists = collect($cart)->firstWhere('id', $articulo->id);

    if ($exists) {
        foreach ($cart as &$item) {
            if ($item['id'] === $articulo->id) {
                $item['cantidad'] += $cantidad;
            }
        }
    } else {
        $cart[] = ['id' => $articulo->id, 'cantidad' => $cantidad];
    }

    session(['cart' => $cart]);
    return redirect()->route('carrito')->with('success', 'Producto agregado al carrito.');
})->name('carrito.agregar');

Route::post('/carrito/actualizar/{articulo}', function (Articulo $articulo, Request $request) {
    $cart = session('cart', []);
    foreach ($cart as &$item) {
        if ($item['id'] === $articulo->id) {
            $item['cantidad'] = max(1, (int) $request->input('cantidad', 1));
        }
    }
    session(['cart' => $cart]);
    return back();
})->name('carrito.actualizar');

Route::delete('/carrito/eliminar/{articulo}', function (Articulo $articulo) {
    $cart = collect(session('cart', []))->reject(fn ($item) => $item['id'] === $articulo->id)->values()->all();
    session(['cart' => $cart]);
    return back();
})->name('carrito.eliminar');

Route::post('/checkout', function () {
    $request = request();
    $request->validate([
        'nombre' => 'required',
        'email' => 'required|email',
        'direccion' => 'required',
    ]);
    session()->forget('cart');
    return redirect()->route('tienda')->with('success', 'Pedido realizado correctamente.');
})->name('checkout');

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('articulos.index');
    }
    return back()->withErrors(['email' => 'Las credenciales no son correctas']);
})->name('login.submit');

Route::get('/register', fn () => view('auth.register'))->name('register');
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);
    Auth::login($user);
    $request->session()->regenerate();
    return redirect()->route('articulos.index');
})->name('register.submit');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('tienda');
})->name('logout');

Route::post('/newsletter', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    return back()->with('success', 'Thanks for signing up, ' . $request->email);
})->name('newsletter');

Route::resource('articulos', ArticuloController::class);
