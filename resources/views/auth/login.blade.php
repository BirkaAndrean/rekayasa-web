@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container" style="max-width: 450px;">

    <h3 class="text-center mb-4 fw-bold">Login</h3>

    {{-- Error Login --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <small>{{ $errors->first() }}</small>
        </div>
    @endif

    {{-- FORM LOGIN --}}
    <form action="/login" method="POST">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input 
                type="email" 
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                required
            >
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input 
                type="password" 
                name="password"
                class="form-control"
                required
            >
        </div>

        {{-- Remember me --}}
        <div class="mb-3 form-check">
            <input 
                type="checkbox" 
                name="remember"
                class="form-check-input"
                id="remember"
            >
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        {{-- Tombol Login --}}
        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>

        {{-- Link Register --}}
        <p class="mt-3 text-center">
            Belum punya akun? 
            <a href="/register">Register</a>
        </p>

    </form>
</div>
@endsection
