@extends('layouts.app')
@section('title', 'Edit Product')
@section('content')
<h1>Edit {{ $product->name }}</h1><form method='POST' action="{{ route('admin.products.update', $product) }}" enctype='multipart/form-data'>@csrf @method('PUT') @include('admin.products._form')<button class='btn btn-bloom'>Save</button></form>
@endsection
