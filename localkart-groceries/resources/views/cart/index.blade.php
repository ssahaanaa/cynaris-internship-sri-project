@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')

<section class="page-section">

    <div class="section-heading">
        <p class="eyebrow">YOUR SELECTION</p>
        <h1>Shopping Cart</h1>
        <p>Review your selected products before checkout.</p>
    </div>

    <div class="cart-box">
        <h2>Your cart is empty</h2>

        <p>
            You haven't added any products to your cart yet.
            Explore our collection to get started.
        </p>

        <a href="/products" class="primary-button">
            Browse Products
        </a>
    </div>

</section>

@endsection