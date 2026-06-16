<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Shopping Cart - Sport Shop</title>
        <link rel="stylesheet" href="{{ asset('css/nike.css') }}">
    </head>
    <body>
        
        <!-- Navigation -->
        <nav class="navbar">
            <a href="/" class="logo">SPORT SHOP</a>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/cart" class="active">Cart ({{ count($cart) }})</a>
            </div>
            <div>
                @auth
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <a href="/admin" style="text-decoration: none; color: #111; font-weight: 500; font-family: var(--font-display);">Hi, {{ auth()->user()->name }}</a>
                        <form action="{{ route('filament.admin.auth.logout') }}" method="POST" style="display: inline; margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="padding: 8px 16px;">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="/admin" class="btn btn-primary">Sign In</a>
                @endauth
            </div>
        </nav>

        <!-- Cart Section -->
        <section class="page-section container">
            <h1 class="animate-fadeInUp" style="margin-bottom: 32px;">Shopping Cart</h1>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            
            @if(empty($cart))
                <div style="text-align: center; padding: 60px 20px;" class="animate-fadeInUp">
                    <p style="font-size: 18px; margin-bottom: 24px;">Your cart is empty</p>
                    <a href="/" class="btn btn-primary">Continue Shopping</a>
                </div>
            @else
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
                    
                    <!-- Cart Items -->
                    <div>
                        @foreach($cart as $productId => $item)
                            <div class="cart-item" style="animation-delay: {{ $loop->iteration * 0.1 }}s;">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px;">
                                @else
                                    <div style="width: 120px; height: 120px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; border-radius: 12px; color: #707072;">No Image</div>
                                @endif
                                
                                <div style="flex: 1;">
                                    <h3 style="margin-bottom: 8px; font-family: var(--font-display);">{{ $item['name'] }}</h3>
                                    <p style="color: #707072; margin-bottom: 12px; font-family: var(--font-display); font-weight: 600;">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                    
                                    <div style="display: flex; align-items: center; gap: 16px;">
                                        <form action="{{ route('cart.update', $productId) }}" method="POST" style="display: flex; align-items: center; gap: 8px;">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 60px; padding: 8px; border: 2px solid #e5e5e5; border-radius: 8px;">
                                            <button type="submit" class="btn btn-secondary" style="padding: 8px 16px;">Update</button>
                                        </form>
                                        
                                        <form action="{{ route('cart.remove', $productId) }}" method="POST">
                                            @csrf
                                            <button type="submit" style="color: var(--color-danger); background: none; border: none; cursor: pointer; font-size: 14px; font-family: var(--font-display); font-weight: 600; letter-spacing: 0.5px;">REMOVE</button>
                                        </form>
                                    </div>
                                </div>
                                
                                <div style="text-align: right;">
                                    <p style="font-weight: 600; font-size: 18px; font-family: var(--font-display); color: var(--color-accent);">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="summary-box">
                        <h3>Order Summary</h3>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                            <span style="font-family: var(--font-ui);">Subtotal</span>
                            <span style="font-family: var(--font-display); font-weight: 600;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                            <span style="font-family: var(--font-ui);">Shipping</span>
                            <span style="font-family: var(--font-display); font-weight: 600;">Free</span>
                        </div>
                        
                        <hr style="margin: 16px 0; border: none; border-top: 2px solid #e5e5e5;">
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 24px;">
                            <span style="font-weight: 600; font-size: 18px; font-family: var(--font-display);">Total</span>
                            <span style="font-weight: 600; font-size: 18px; font-family: var(--font-display); color: var(--color-accent);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary" style="width: 100%; text-align: center; display: block;">Proceed to Checkout</a>
                        
                        <a href="{{ route('cart.clear') }}" class="btn btn-secondary" style="width: 100%; text-align: center; display: block; margin-top: 12px;">Clear Cart</a>
                    </div>
                </div>
            @endif
        </section>

        <!-- Footer -->
        <footer>
            <div class="container">
                <h2 style="margin-bottom: 24px; color: #FFF;">SPORT SHOP</h2>
                <p>&copy; {{ date('Y') }} Sport Shop Inc. All rights reserved.</p>
            </div>
        </footer>

    </body>
</html>
