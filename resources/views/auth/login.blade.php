@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
<h1 class="h4">Welcome back</h1>
<form method="POST" action="{{ route('login') }}">@csrf
    <label class="form-label">Email</label><input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required autofocus>
    <label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
    <div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
    @error('email')<div class="alert alert-danger">{{ $message }}</div>@enderror
    <button class="btn btn-bloom w-100 rounded-pill">Login</button>
</form><p class="mt-3 mb-0">New to Baby Bloom? <a href="{{ route('register') }}">Create an account</a></p>
</div></div></div>
@endsection
