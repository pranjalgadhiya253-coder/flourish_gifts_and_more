@extends('users.layout.master')
@section('content')

    <h1>{{ $product->name }}</h1>
    <img src="{{ asset('images/') }}/${item.type}/${item.image}" alt="${item.name}" width="100">
    <p>Price: ${{ $product->price }}</p>

    <button id="addToCartBtn">Add to Cart</button>

    <script>
        // Get product details
        const product = @json($product);

        document.getElementById('addToCartBtn').addEventListener('click', function() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];

            // Check if the product already exists in the cart
            let existingProduct = cart.find(item => item.id === product.id);
            
            if (existingProduct) {
                existingProduct.quantity++;
            } else {
                // Add new product to cart
                product.quantity = 1;
                cart.push(product);
            }

            // Save cart to local storage
            localStorage.setItem('cart', JSON.stringify(cart));

            // Redirect to the cart page
            window.location.href = '/cart';  // This redirects to the cart page
        });
    </script>

@endsection
