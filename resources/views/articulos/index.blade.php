@extends('layouts.admin')

@section('admin')
<section class="stat-grid">
    <article>
        <span>Total Products</span>
        <strong>{{ $totalArticulos }}</strong>
        <small>Total products</small>
    </article>
    <article>
        <span>Active Sales</span>
        <strong class="ok">0</strong>
        <small>Active sales</small>
    </article>
    <article>
        <span>Low Stock</span>
        <strong class="warn">0</strong>
        <small>Items with low stock</small>
    </article>
    <article>
        <span>Categories</span>
        <strong>{{ $totalCategorias }}</strong>
        <small>Product categories</small>
    </article>
</section>

<section class="catalog-card">
    <div class="catalog-heading">
        <h1>Product Catalog (CRUD)</h1>
        <div class="heading-actions">
            <a class="button-green" href="{{ route('articulos.create') }}">+ Add New Product</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table class="catalog-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Color</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articulos as $articulo)
                    <tr>
                        <td>
                            @if($articulo->imagen)
                                <img class="product-thumb" src="{{ Storage::url($articulo->imagen) }}" alt="{{ $articulo->nombre }}">
                            @else
                                <span class="product-placeholder">T</span>
                            @endif
                        </td>
                        <td><strong>{{ $articulo->nombre }}</strong></td>
                        <td>{{ strtoupper(substr($articulo->slug, 0, 8)) }}</td>
                        <td>{{ $articulo->categoria }}</td>
                        <td>{{ $articulo->color }}</td>
                        <td>{{ $articulo->talla }}</td>
                        <td>${{ number_format($articulo->precio ?? 0, 2) }}</td>
                        <td>{{ $articulo->stock ?? 0 }}</td>
                        <td><span class="status-active">Active</span></td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('articulos.show', $articulo) }}" title="Ver">👁</a>
                                <a href="{{ route('articulos.edit', $articulo) }}" title="Editar">✎</a>
                                <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Eliminar">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">No hay productos. Crea el primero.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-area">{{ $articulos->links() }}</div>
</section>
@endsection
