@extends('layouts.app')

@section('content')
<style>
    /* Background estetik */
    body {
        background: linear-gradient(135deg, #0f4c55, #1b6b72, #2e8a8c);
        background-size: cover;
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
    }

    .about-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        text-align: center;
    }

    .about-box {
        background: rgba(255, 255, 255, 0.1); /* Transparan elegan */
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 15px;
        max-width: 700px;
        width: 100%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    p {
        font-size: 1.2rem;
        line-height: 1.7;
    }

    .btn-about {
        margin-top: 20px;
        padding: 10px 20px;
        font-size: 1rem;
        border-radius: 25px;
        border: none;
        background-color: #fddf78;
        color: #0f4c55;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-about:hover {
        background-color: #ffd45c;
        transform: translateY(-2px);
    }
</style>

<div class="about-container">
    <div class="about-box">
        <h1>✨ Tentang Kami</h1>
        <p>
            Selamat datang di website Universitas Pamulang.  
            Website ini dibuat untuk memudahkan mahasiswa dalam mengakses informasi dan mengelola data akademik secara efisien dan modern.
        </p>
        <a href="{{ route('home') }}" class="btn-about">Kembali ke Beranda</a>
    </div>
</div>
@endsection
