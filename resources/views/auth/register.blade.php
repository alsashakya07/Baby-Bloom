@extends('layouts.app')
@section('title', 'Create Account')
@section('content')
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
<h1 class="h4">Create your account</h1>
<form method="POST" action="{{ route('register') }}">@csrf
    <label class="form-label">Full name</label><input name="name" class="form-control mb-3" value="{{ old('name') }}" required>
    <label class="form-label">Email</label><input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required>
    <label class="form-label">Phone</label><input name="phone" class="form-control mb-3" placeholder="98XXXXXXXX" value="{{ old('phone') }}">
    <label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
    <label class="form-label">Confirm password</label><input type="password" name="password_confirmation" class="form-control mb-3" required>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <button class="btn btn-bloom w-100 rounded-pill">Register</button>
</form><p class="mt-3 mb-0">Already have an account? <a href="{{ route('login') }}">Login</a></p>
</div></div></div>
@endsection
