@extends('layouts.app')

@section('title', $title)

@section('content')
<style>
    .hero {
        text-align: center;
        padding: 100px 20px 60px;
        background: radial-gradient(ellipse at top, rgba(0,212,255,0.1) 0%, transparent 70%);
    }
    .hero h1 {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00d4ff, #7b2ff7, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 15px;
    }
    .hero p {
        font-size: 1.1rem;
        color: #888;
        margin-bottom: 40px;
    }
    .btn {
        display: inline-block;
        padding: 14px 35px;
        background: linear-gradient(135deg, #00d4ff, #7b2ff7);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0,212,255,0.3);
    }
    .features {
        display: flex;
        justify-content: center;
        gap: 30px;
        padding: 60px 40px;
        flex-wrap: wrap;
    }
    .card {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 35px 30px;
        width: 260px;
        text-align: center;
        transition: transform 0.3s, border-color 0.3s;
    }
    .card:hover {
        transform: translateY(-8px);
        border-color: rgba(0,212,255,0.4);
    }
    .card .icon { font-size: 2.5rem; margin-bottom: 15px; }
    .card h3 { color: #00d4ff; margin-bottom: 10px; }
    .card p { color: #888; font-size: 0.9rem; line-height: 1.6; }
</style>

<div class="hero">
    <h1>{{ $greeting }}</h1>
    <p>{{ $subtitle }}</p>
    <a href="/about" class="btn">Learn More →</a>
</div>

<div class="features">
    @foreach($features as $feature)
    <div class="card">
        <div class="icon">{{ $feature['icon'] }}</div>
        <h3>{{ $feature['title'] }}</h3>
        <p>{{ $feature['desc'] }}</p>
    </div>
    @endforeach
</div>

@endsection
