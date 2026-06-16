<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Order Details - Sport Shop</title>
        <link rel="stylesheet" href="{{ asset('css/nike.css') }}">
    </head>
    <body>
        
        <!-- Navigation -->
        <nav class="navbar">
            <a href="/" class="logo">SPORT SHOP</a>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/cart">Cart ({{ count(session()->get('cart', [])) }})</a>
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

        <!-- Order Detail Section -->
        <section class="page-section container">
            <div class="animate-fadeInUp" style="margin-bottom: 32px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div>
                    <a href="/" style="text-decoration: none; color: var(--color-medium-gray); font-size: 14px; display: inline-flex; align-items: center; margin-bottom: 8px; font-family: var(--font-display); letter-spacing: 0.5px;">&larr; BACK TO SHOPPING</a>
                    <h1>Order #{{ $order->order_number }}</h1>
                    <p style="color: var(--color-medium-gray); margin-top: 4px; font-family: var(--font-ui);">Placed on {{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                
                <!-- Status Badge -->
                <div>
                    @php
                        $statusColors = [
                            'pending' => ['bg' => '#FFF3E0', 'text' => '#E65100'],
                            'processing' => ['bg' => '#E3F2FD', 'text' => '#0D47A1'],
                            'shipped' => ['bg' => '#F3E5F5', 'text' => '#4A148C'],
                            'completed' => ['bg' => '#E8F5E9', 'text' => '#1B5E20'],
                            'cancelled' => ['bg' => '#FFEBEE', 'text' => '#B71C1C']
                        ];
                        $colors = $statusColors[$order->status] ?? ['bg' => '#EEEEEE', 'text' => '#333333'];
                    @endphp
                    <span class="status-badge" style="background: {{ $colors['bg'] }}; color: {{ $colors['text'] }};">
                        {{ $order->status }}
                    </span>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
                
                <!-- Order Items List -->
                <div>
                    <div class="order-panel">
                        <div class="order-panel-header">
                            <h3 style="margin: 0; letter-spacing: 1px;">Items Ordered</h3>
                        </div>
                        
                        <div style="padding: 0 20px;">
                            @foreach($order->items as $item)
                                <div style="display: flex; gap: 20px; padding: 20px 0; border-bottom: 1px solid #e5e5e5; align-items: center; animation: fadeInUp 0.3s {{ $loop->iteration * 0.1 }}s both;">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image->image_path) }}" alt="{{ $item->product->name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e5e5;">
                                    @else
                                        <div style="width: 80px; height: 80px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #707072; font-size: 11px; border: 1px solid #e5e5e5;">No Image</div>
                                    @endif
                                    
                                    <div style="flex: 1;">
                                        <h4 style="margin: 0 0 4px 0; font-size: 16px; font-family: var(--font-display);">{{ $item->product->name }}</h4>
                                        <p style="color: var(--color-medium-gray); font-size: 14px; margin: 0; font-family: var(--font-ui);">Rp {{ number_format($item->price, 0, ',', '.') }} &times; {{ $item->quantity }}</p>
                                    </div>
                                    
                                    <div style="text-align: right;">
                                        <p style="font-weight: 600; margin: 0; font-size: 16px; font-family: var(--font-display); color: var(--color-accent);">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; background: var(--color-off-white);">
                            <span style="font-size: 16px; font-weight: 500; font-family: var(--font-display); letter-spacing: 1px;">Subtotal</span>
                            <span style="font-size: 18px; font-weight: 600; font-family: var(--font-display); color: var(--color-accent);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping & Payment Info -->
                <div>
                    <!-- Total Payment -->
                    <div class="order-info-box">
                        <h3 style="margin-top: 0; margin-bottom: 16px; letter-spacing: 1px;">Total Payment</h3>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 15px;">
                            <span style="color: var(--color-medium-gray); font-family: var(--font-ui);">Payment Method:</span>
                            <span style="font-weight: 600; font-family: var(--font-display);">Bank Transfer / COD</span>
                        </div>
                        <hr style="margin: 16px 0; border: none; border-top: 2px solid #e5e5e5;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; font-size: 18px; font-family: var(--font-display); letter-spacing: 1px;">Total Paid:</span>
                            <span style="font-weight: 600; font-size: 22px; color: var(--color-accent); font-family: var(--font-display);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Shipping Address Info -->
                    <div class="shipping-box">
                        <h3 style="margin-top: 0; margin-bottom: 16px; letter-spacing: 1px;">Shipping Details</h3>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; color: var(--color-medium-gray); text-transform: uppercase; font-weight: 600; margin-bottom: 4px; font-family: var(--font-display); letter-spacing: 1px;">Recipient Name</label>
                            <span style="font-weight: 500; font-size: 15px; font-family: var(--font-ui);">{{ $order->user->name }}</span>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; color: var(--color-medium-gray); text-transform: uppercase; font-weight: 600; margin-bottom: 4px; font-family: var(--font-display); letter-spacing: 1px;">Email</label>
                            <span style="font-weight: 500; font-size: 15px; font-family: var(--font-ui);">{{ $order->user->email }}</span>
                        </div>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 12px; color: var(--color-medium-gray); text-transform: uppercase; font-weight: 600; margin-bottom: 4px; font-family: var(--font-display); letter-spacing: 1px;">Phone Number</label>
                            <span style="font-weight: 500; font-size: 15px; font-family: var(--font-ui);">{{ $order->phone }}</span>
                        </div>
                        
                        <div>
                            <label style="display: block; font-size: 12px; color: var(--color-medium-gray); text-transform: uppercase; font-weight: 600; margin-bottom: 4px; font-family: var(--font-display); letter-spacing: 1px;">Shipping Address</label>
                            <span style="font-size: 15px; line-height: 1.5; display: block; font-family: var(--font-ui);">{{ $order->shipping_address }}</span>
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
