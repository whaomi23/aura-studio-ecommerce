@extends('layouts.admin')

@section('admin')
<div class="form-panel">
    <h1>Edit Product</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articulos.update', $articulo) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nombre">Product Name</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $articulo->nombre) }}" required>
        </div>
        <div class="form-group">
            <label for="slug">SKU / Slug</label>
            <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $articulo->slug) }}" required>
        </div>
        <div class="form-group">
            <label for="categoria">Category</label>
            <input type="text" id="categoria" name="categoria" class="form-control" value="{{ old('categoria', $articulo->categoria) }}" required>
        </div>
        <div class="form-group">
            <label for="color">Color</label>
            <input type="text" id="color" name="color" class="form-control" value="{{ old('color', $articulo->color) }}" required>
        </div>
        <div class="form-group">
            <label for="talla">Size</label>
            <input type="text" id="talla" name="talla" class="form-control" value="{{ old('talla', $articulo->talla) }}" required>
        </div>
        <div class="form-group">
            <label for="precio">Price</label>
            <input type="number" id="precio" name="precio" class="form-control" value="{{ old('precio', $articulo->precio) }}" min="0" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', $articulo->stock) }}" min="0" required>
        </div>
        <div class="form-group">
            <label for="imagen">Image</label>
            <input type="file" id="imagen" name="imagen" class="form-control-file" accept="image/*">
            @if($articulo->imagen)
                <p style="margin:8px 0 0;font-size:13px;color:#6b7280">Imagen actual:</p>
                <img src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}" width="72" style="margin-top:8px;border-radius:8px">
            @endif
        </div>
        <div class="form-actions">
            <a class="button-ghost" href="{{ route('articulos.index') }}">Cancel</a>
            <button type="submit" class="button-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection
