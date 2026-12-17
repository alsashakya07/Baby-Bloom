@extends('layouts.app')
@section('title', 'Admin — Products')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1>Products</h1><a href="{{ route('admin.products.create') }}" class="btn btn-bloom">+ Add Product</a></div>
<form method="GET" class="d-flex gap-2 mb-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search products…"><button class="btn btn-outline-secondary">Search</button></form>
<table class="table align-middle"><thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th></th></tr></thead><tbody>
@foreach($products as $p)<tr><td>{{ $p->name }}<br><small class="text-muted">{{ $p->sku }}</small></td><td>{{ $p->category->name ?? '—' }}</td><td>Rs. {{ number_format($p->price) }}</td><td>{{ $p->stock }}</td><td>{{ $p->is_featured ? '⭐' : '—' }}</td>
<td class="text-end"><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@endforeach
</tbody></table>
{{ $products->links() }}
@endsection
