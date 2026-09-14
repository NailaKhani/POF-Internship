@extends('layouts.app')

@section('title', $title)

@section('content')
<style>
    .contact-container { max-width: 700px; margin: 60px auto; padding: 0 30px; text-align: center; }
    .contact-container h1 {
        font-size: 2.5rem;
        background: linear-gradient(135deg, #00d4ff, #7b2ff7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }
    .contact-container p.subtitle { color: #888; margin-bottom: 50px; }
    .contact-cards { display: flex; flex-direction: column; gap: 20px; text-align: left; }
    .contact-card {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 14px;
        padding: 25px 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: border-color 0.3s, transform 0.3s;
    }
    .contact-card:hover { border-color: rgba(0,212,255,0.4); transform: translateX(5px); }
    .contact-icon { font-size: 2rem; min-width: 45px; }
    .contact-info label { color: #888; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
    .contact-info p { color: #e0e0e0; margin-top: 4px; font-size: 0.95rem; }
</style>

<div class="contact-container">
    <h1>📬 {{ $title }}</h1>
    <p class="subtitle">Get in touch with the POFIT Department</p>

    <div class="contact-cards">
        <div class="contact-card">
            <div class="contact-icon">📍</div>
            <div class="contact-info">
                <label>Address</label>
                <p>{{ $address }}</p>
            </div>
        </div>
        <div class="contact-card">
            <div class="contact-icon">🏢</div>
            <div class="contact-info">
                <label>Department</label>
                <p>{{ $dept }}</p>
            </div>
        </div>
        <div class="contact-card">
            <div class="contact-icon">📧</div>
            <div class="contact-info">
                <label>Email</label>
                <p>{{ $email }}</p>
            </div>
        </div>
        <div class="contact-card">
            <div class="contact-icon">📞</div>
            <div class="contact-info">
                <label>Phone</label>
                <p>{{ $phone }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
