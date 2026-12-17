@extends('layouts.app')
@section('title', 'Banners')
@section('content')
<h1>Banners</h1>@foreach($banners as $b)<p>{{ $b->title }}</p>@endforeach {{ $banners->links() }}
@endsection
