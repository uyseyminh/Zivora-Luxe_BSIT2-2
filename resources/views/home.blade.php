@extends('layouts.app')

@section('title', 'Welcome')

@section('nav-links')
    <a href="/">Home</a>
    <a href="/products">Products</a>
    <a href="/cart">Cart</a>
    <a href="/my-orders">My Orders</a>
@endsection

@section('content')
    <div class="intro-text" style="text-align: center; background: #e6cfff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <h2 style="color: #b159d8; margin-bottom: 20px; font-size: 2em;">Welcome to Zivora Luxe</h2>
        <p style="font-size: 1.2em; color: #555; line-height: 1.5;">Your one-stop destination for luxury bags, accessories, and premium fashion items. Explore our products!</p>
    </div>
@endsection

