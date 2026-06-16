<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Success - Sport Shop</title>
    <link rel="stylesheet" href="{{ asset('css/nike.css') }}">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="/" class="logo">SPORT SHOP</a>
        <div class="nav-links">
            <a href="/">Home</a>
        </div>
        <div>
            @auth
                <div style="display: flex; align-items: center; gap: 16px;">
                    <a href="/admin"
                        style="text-decoration: none; color: #111; font-weight: 500; font-family: var(--font-display);">Hi,
                        {{ auth()->user()->name }}</a>
                    <form action="{{ route('filament.admin.auth.logout') }}" method="POST"
                        style="display: inline; margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 8px 16px;">Logout</button>
                    </form>
                </div>
            @else
                <a href="/admin" class="btn btn-primary">Sign In</a>
            @endauth
        </div>
    </nav>

    <!-- Success Section -->
    <section class="page-section container" style="text-align: center;">
        <div class="success-box">
            <div class="success-icon">&#10003;</div>

            <h1 style="margin-bottom: 16px;">Order Placed Successfully!</h1>

            <p style="color: var(--color-medium-gray); margin-bottom: 32px;">
                Thank you for your purchase. Your order has been received and is being processed.
            </p>

            <div style="background: white; padding: 24px; border-radius: 12px; margin-bottom: 32px; text-align: left;">
                <h3 style="margin-bottom: 16px;">Order Details</h3>

                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                    <span style="color: var(--color-medium-gray);">Order Number:</span>
                    <span style="font-weight: 600; font-family: var(--font-display);">{{ $order->order_number }}</span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                    <span style="color: var(--color-medium-gray);">Status:</span>
                    <span class="status-badge" style="background: #FFF3E0; color: #E65100;">{{ $order->status }}</span>
                </div>

                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--color-medium-gray);">Total Amount:</span>
                    <span style="font-weight: 600; font-family: var(--font-display); color: var(--color-accent);">Rp
                        {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div style="display: flex; gap: 16px; justify-content: center;">
                <a href="/" class="btn btn-primary">Continue Shopping</a>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">View Order</a>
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