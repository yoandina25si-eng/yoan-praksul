
@extends('layouts.guest')

@section('title', 'Home - Furniro')

@section('content')
<style>
    .furniro-hero {
        background: #f9f1e7;
        min-height: 430px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 50px 8%;
    }
    .furniro-box {
        background: #fff3e3;
        max-width: 500px;
        padding: 40px;
    }
    .furniro-box small { letter-spacing: 3px; font-weight: bold; }
    .furniro-box h1 { font-size: 42px; color: #b88e2f; margin: 15px 0; }
    .furniro-box p { line-height: 1.8; }
    .furniro-btn {
        display: inline-block;
        background: #b88e2f;
        color: white;
        padding: 16px 35px;
        text-decoration: none;
        margin-top: 15px;
        font-weight: bold;
    }
    .furniro-products { padding: 55px 8%; text-align: center; }
    .furniro-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: 30px;
    }
    .furniro-card { background: #f4f5f7; text-align: left; }
    .furniro-card img { width: 100%; height: 230px; object-fit: cover; }
    .furniro-card div { padding: 15px; }
    .furniro-card h3 { margin: 5px 0; }
    @media(max-width:700px) {
        .furniro-grid { grid-template-columns: repeat(2, 1fr); }
        .furniro-box h1 { font-size: 30px; }
    }
</style>

<section class="furniro-hero">
    <div class="furniro-box">
        <small>NEW ARRIVAL</small>
        <h1>Discover Our New Collection</h1>
        <p>Find beautiful furniture to make your home more comfortable and elegant.</p>
        <a href="#products" class="furniro-btn">BUY NOW</a>
    </div>
</section>

<section class="furniro-products" id="products">
    <h2>Our Products</h2>
    <p>Discover our most popular furniture collection</p>

    <div class="furniro-grid">
        <div class="furniro-card">
            <img src="{{ asset('guest/_next/static/media/product-syltherine.0zdc9h5_x58aq.webp') }}" alt="Syltherine">
            <div><h3>Syltherine</h3><p>Stylish cafe chair</p></div>
        </div>
        <div class="furniro-card">
            <img src="{{ asset('guest/_next/static/media/product-leviosa.3uc4p5p2mk1v2.webp') }}" alt="Leviosa">
            <div><h3>Leviosa</h3><p>Modern lounge chair</p></div>
        </div>
        <div class="furniro-card">
            <img src="{{ asset('guest/_next/static/media/product-lolito.0fel5lzr4b-1t.webp') }}" alt="Lolito">
            <div><h3>Lolito</h3><p>Luxury big sofa</p></div>
        </div>
        <div class="furniro-card">
            <img src="{{ asset('guest/_next/static/media/product-respira.40n6nxi5utpm-.webp') }}" alt="Respira">
            <div><h3>Respira</h3><p>Outdoor bar table</p></div>
        </div>
    </div>
</section>
@endsection
