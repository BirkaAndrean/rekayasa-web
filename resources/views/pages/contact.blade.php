@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #0f4c55, #1b6b72, #2e8a8c);
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .contact-container {
        max-width: 800px;
        margin: 60px auto;
        padding: 30px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    .contact-container h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .contact-container p {
        font-size: 1rem;
        margin-bottom: 30px;
    }

    .contact-info {
        list-style: none;
        padding: 0;
        font-size: 1.1rem;
        line-height: 2;
    }

    .contact-info li {
        margin: 8px 0;
    }

    .icon {
        margin-right: 8px;
        font-weight: bold;
    }

    .btn-back {
        margin-top: 20px;
        padding: 10px 20px;
        border-radius: 25px;
        background-color: #fddf78;
        color: #0f4c55;
        font-weight: 600;
        border: none;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-back:hover {
        background-color: #ffd45c;
        transform: translateY(-2px);
    }
</style>

<div class="contact-container">
    <h1>📬 Contact Information</h1>
    <p>Feel free to reach out if you have questions, collaborations, or just want to say hi!</p>

    <ul class="contact-info">
        <li><span class="icon">👤</span> Nama: <strong>Birka Andrean</strong></li>
        <li><span class="icon">🎓</span> Jurusan: <strong>Sistem Informasi</strong></li>
        <li><span class="icon">📞</span> No HP: <strong>0821-3321-2xxx</strong></li>
        <li><span class="icon">📧</span> Email: <strong>example@mail.com</strong></li>
    </ul>

    <a href="{{ route('home') }}" class="btn-back">⬅ Back to Home</a>
</div>
@endsection
