@extends('layouts.app')
@section('title', 'Add Product')
@section('content')
<h1>Add Product</h1><form method='POST' action="{{ route('admin.products.store') }}" enctype='multipart/form-data'>@csrf @include('admin.products._form')<button class='btn btn-bloom'>Create</button></form>
@endsection
