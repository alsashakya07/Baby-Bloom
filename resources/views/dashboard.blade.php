@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Welcome back, {{ auth()->user()->name }}!</h1>
                    <p class="text-muted">You're logged in to Baby Bloom.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-primary">My Orders</a>
                        <a href="{{ route('wishlist.index') }}" class="btn btn-outline-secondary">My Wishlist</a>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">My Cart</a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">My Profile</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">Admin Dashboard</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
