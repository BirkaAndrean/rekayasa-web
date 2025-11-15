@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container" style="max-width: 500px;">
    <h3 class="text-center mb-4">Register</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <small>{{ $errors->first() }}</small>
        </div>
    @endif

    <form action="{{ route('register.attempt') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input 
                type="text" 
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                required
            >
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label>Email</label>
            <input 
                type="email" 
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                required
            >
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label>Password</label>
            <input 
                type="password" 
                name="password"
                class="form-control" 
                required
            >
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input 
                type="password" 
                name="password_confirmation"
                class="form-control" 
                required
            >
        </div>

        {{-- Tombol Register --}}
        <button type="submit" class="btn btn-success w-100">
            Register
        </button>

        {{-- Link ke Login --}}
        <p class="mt-3 text-center">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </p>
    </form>
</div>
@endsection
