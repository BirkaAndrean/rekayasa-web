@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-4 bg-white rounded shadow">
    <h4>Selamat datang, {{ Auth::user()->name }}!</h4>

    <form action="{{ route('logout') }}" method="POST" class="mt-3">
        @csrf
        <button class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection
