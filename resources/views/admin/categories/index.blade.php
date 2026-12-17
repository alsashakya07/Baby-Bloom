@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<h1>Categories</h1>@foreach($categories as $c)<p>{{ $c->name }} ({{ $c->products_count ?? $c->products->count() }} products)</p>@endforeach {{ $categories->links() }}
@endsection
