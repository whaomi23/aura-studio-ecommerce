@extends('layouts.admin')

@section('admin')
<div class="form-panel">
    <h1>Add New Product</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articulos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="nombre">Product Name</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>
        <div class="form-group">
            <label for="slug">SKU / Slug</label>
            <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="se genera si lo dejas vacío">
        </div>
        <div class="form-group">
            <label for="categoria">Category</label>
            <input type="text" id="categoria" name="categoria" class="form-control" value="{{ old('categoria') }}" required>
        </div>
        <div class="form-group">
            <label for="color">Color</label>
            <input type="text" id="color" name="color" class="form-control" value="{{ old('color') }}" required>
        </div>
        <div class="form-group">
            <label for="talla">Size</label>
            <input type="text" id="talla" name="talla" class="form-control" value="{{ old('talla') }}" required>
        </div>
        <div class="form-group">
            <label for="precio">Price</label>
            <input type="number" id="precio" name="precio" class="form-control" value="{{ old('precio', 0) }}" min="0" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
        </div>
        <div class="form-group">
            <label for="imagen">Image</label>
            <input type="file" id="imagen" name="imagen" class="form-control-file" accept="image/*">
        </div>
        <div class="form-actions">
            <a class="button-ghost" href="{{ route('articulos.index') }}">Cancel</a>
            <button type="submit" class="button-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection
