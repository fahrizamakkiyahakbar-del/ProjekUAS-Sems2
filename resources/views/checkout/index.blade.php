<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Checkout - Sport Shop</title>
        <link rel="stylesheet" href="{{ asset('css/nike.css') }}">
    </head>
    <body>
        
        <!-- Navigation -->
        <nav class="navbar">
            <a href="/" class="logo">SPORT SHOP</a>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/cart">Cart ({{ count($cart) }})</a>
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

        <!-- Checkout Section -->
        <section class="page-section container">
            <h1 class="animate-fadeInUp" style="margin-bottom: 32px;">Checkout</h1>
            
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
                
                <!-- Checkout Form -->
                <div class="animate-slideInLeft">
                    <form action="{{ route('checkout.store') }}" method="POST" style="background: var(--color-off-white); padding: 32px; border-radius: 12px;">
                        @csrf
                        
                        <h2 style="margin-bottom: 24px;">Shipping Information</h2>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Name</label>
                            <input type="text" name="name" required value="{{ old('name', auth()->user()?->name) }}" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; box-sizing: border-box;">
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email</label>
                            <input type="email" name="email" required value="{{ old('email', auth()->user()?->email) }}" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; box-sizing: border-box;">
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Phone</label>
                            <input type="text" name="phone" required value="{{ old('phone', auth()->user()?->phone) }}" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; box-sizing: border-box;">
                        </div>
                        
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Shipping Address</label>
                            <textarea name="address" required rows="4" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; box-sizing: border-box; resize: vertical;">{{ old('address') }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Place Order</button>
                    </form>
                </div>
                
                <!-- Order Summary -->
                <div class="animate-slideInRight">
                    <div class="summary-box">
                        <h3>Order Summary</h3>
                        
                        @foreach($cart as $item)
                            <div style="display: flex; gap: 12px; margin-bottom: 16px; animation: fadeInUp 0.3s {{ $loop->iteration * 0.1 }}s both;">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <div style="width: 60px; height: 60px; background: #e5e5e5; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #707072; font-size: 12px;">No Image</div>
                                @endif
                                
                                <div style="flex: 1;">
                                    <p style="font-weight: 600; margin-bottom: 4px; font-family: var(--font-display);">{{ $item['name'] }}</p>
                                    <p style="color: #707072; font-size: 14px;">Qty: {{ $item['quantity'] }}</p>
                                </div>
                                
                                <div style="text-align: right;">
                                    <p style="font-weight: 600; font-family: var(--font-display); color: var(--color-accent);">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                        
                        <hr style="margin: 16px 0; border: none; border-top: 2px solid #e5e5e5;">
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                            <span style="font-family: var(--font-ui);">Subtotal</span>
                            <span style="font-family: var(--font-display); font-weight: 600;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                            <span style="font-family: var(--font-ui);">Shipping</span>
                            <span style="font-family: var(--font-display); font-weight: 600;">Free</span>
                        </div>
                        
                        <hr style="margin: 16px 0; border: none; border-top: 2px solid #e5e5e5;">
                        
                        <div style="display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; font-size: 20px; font-family: var(--font-display);">Total</span>
                            <span style="font-weight: 600; font-size: 20px; font-family: var(--font-display); color: var(--color-accent);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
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
