@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">FRESHNESS, DELIVERED DAILY</p>

        <h1>Everyday Essentials.<br>Better Living.</h1>

        <p class="hero-description">
            Discover fresh groceries and everyday essentials
            carefully selected for your home.
        </p>

        <a href="/products" class="primary-button">
            Explore Products
        </a>
    </div>
</section>

<section class="categories">
    <div class="section-heading">
        <p class="eyebrow">EXPLORE OUR COLLECTION</p>
        <h2>Shop by Category</h2>
    </div>

    <div class="category-list">
        <div class="category-card">
            <h3>Fresh Vegetables</h3>
            <p>Quality vegetables for everyday cooking.</p>
        </div>

        <div class="category-card">
            <h3>Fresh Fruits</h3>
            <p>Seasonal fruits selected with care.</p>
        </div>

        <div class="category-card">
            <h3>Dairy Products</h3>
            <p>Daily dairy essentials for your family.</p>
        </div>

        <div class="category-card">
            <h3>Bakery</h3>
            <p>Freshly stocked bakery essentials.</p>
        </div>
    </div>
</section>

<section class="benefits">
    <div class="section-heading">
        <p class="eyebrow">THE LOCAL KART DIFFERENCE</p>
        <h2>A Better Way to Shop</h2>
    </div>

    <div class="benefit-list">
        <div>
            <h3>Quality Products</h3>
            <p>Everyday essentials selected for quality and freshness.</p>
        </div>

        <div>
            <h3>Simple Shopping</h3>
            <p>Browse products and manage your shopping with ease.</p>
        </div>

        <div>
            <h3>Convenient Payment</h3>
            <p>Pay for your order conveniently with cash on delivery.</p>
        </div>
    </div>
</section>

@endsection