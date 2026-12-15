@extends('layouts.app')

@section('title', 'Products')

@section('content')

<section class="page-section">

    <div class="section-heading">
        <p class="eyebrow">OUR COLLECTION</p>
        <h1>All Products</h1>
        <p>Explore our selection of everyday grocery essentials.</p>
    </div>

    <div class="product-list">

        <div class="product-card">
            <div class="product-image">Fresh Apples</div>
            <div class="product-details">
                <h3>Fresh Apples</h3>
                <p>₹120 / kg</p>
                <button class="secondary-button">Add to Cart</button>
            </div>
        </div>

        <div class="product-card">
            <div class="product-image">Fresh Broccoli</div>
            <div class="product-details">
                <h3>Fresh Broccoli</h3>
                <p>₹60 / piece</p>
                <button class="secondary-button">Add to Cart</button>
            </div>
        </div>

        <div class="product-card">
            <div class="product-image">Fresh Milk</div>
            <div class="product-details">
                <h3>Fresh Milk</h3>
                <p>₹30 / litre</p>
                <button class="secondary-button">Add to Cart</button>
            </div>
        </div>

        <div class="product-card">
            <div class="product-image">Brown Bread</div>
            <div class="product-details">
                <h3>Brown Bread</h3>
                <p>₹45 / pack</p>
                <button class="secondary-button">Add to Cart</button>
            </div>
        </div>

    </div>

</section>

@endsection