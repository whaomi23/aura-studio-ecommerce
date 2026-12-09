<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\User;


class ArticuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articulos = Articulo::latest()->paginate(8);
        $totalArticulos = Articulo::count();
        $totalCategorias = Articulo::distinct('categoria')->count('categoria');
        $totalRegistros = User::count();

        return view('articulos.index', compact('articulos', 'totalArticulos', 'totalCategorias', 'totalRegistros'));
    }
    

  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articulos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'slug' => 'nullable|unique:articulos',
            'color' => 'required',
            'talla' => 'required',
            'categoria' => 'required',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagenPath = '';
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('imagenes', 'public');
        }

        Articulo::create([
            'nombre' => $request->nombre,
            'slug' => $request->slug ?: Str::slug($request->nombre) . '-' . Str::random(4),
            'color' => $request->color,
            'talla' => $request->talla,
            'categoria' => $request->categoria,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'imagen' => $imagenPath,
        ]);

        return redirect()->route('articulos.index')->with('success', 'Artículo creado con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Articulo $articulo)
    {
        return view('articulos.show', compact('articulo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Articulo $articulo)
    {
        return view('articulos.edit', compact('articulo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Articulo $articulo)
    {
        $request->validate([
            'nombre' => 'required',
            'slug' => 'required|unique:articulos,slug,' . $articulo->id,
            'color' => 'required',
            'talla' => 'required',
            'categoria' => 'required',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Actualizar imagen si se sube una nueva
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('imagenes', 'public');

            // Eliminar la imagen anterior si existe
            if ($articulo->imagen && Storage::exists('public/' . $articulo->imagen)) {
                Storage::delete('public/' . $articulo->imagen);
            }

            // Asignar la nueva imagen
            $articulo->imagen = $imagenPath;
        }

        // Actualizar los demás campos
        $articulo->update([
            'nombre' => $request->nombre,
            'slug' => $request->slug,
            'color' => $request->color,
            'talla' => $request->talla,
            'categoria' => $request->categoria,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'imagen' => $articulo->imagen, // Incluir la imagen si fue actualizada
        ]);

        return redirect()->route('articulos.index')->with('success', 'Artículo actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Articulo $articulo)
    {
        // Eliminar la imagen si existe
        if ($articulo->imagen && Storage::exists('public/' . $articulo->imagen)) {
            Storage::delete('public/' . $articulo->imagen);
        }

        // Eliminar el artículo
        $articulo->delete();

        return redirect()->route('articulos.index')->with('success', 'Artículo eliminado con éxito');
    }
}
