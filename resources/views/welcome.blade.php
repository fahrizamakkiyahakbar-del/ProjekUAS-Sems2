<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sport Shop - Chase Greatness</title>
    <link rel="stylesheet" href="{{ asset('css/nike.css') }}">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="/" class="logo">SPORT SHOP</a>
        <div class="nav-links">
            <a href="#categories">Categories</a>
            <a href="#products">New Arrivals</a>
            <a href="/cart">Cart ({{ count(session()->get('cart', [])) }})</a>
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

    <!-- Hero Section -->
    <section class="hero" style="padding-top: 0; padding-bottom: 0;">
        <img src="{{ asset('images/hero.png') }}" alt="Athlete running">
        <div class="hero-overlay"></div>
        <div class="container hero-content" style="padding-bottom: 60px;">
            <h1 class="display-text animate-fadeInUp">CHASE<br>GREATNESS</h1>
            <p class="animate-fadeInUp delay-2">Gear up with the latest innovations designed to push your limits.
                Engineered for athletes who demand the best.</p>
            <a href="#products" class="btn btn-white animate-fadeInUp delay-4">Shop Now</a>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="container">
        <h2 class="animate-fadeInUp" style="margin-bottom: 24px;">Featured Categories</h2>

        <div class="grid grid-4">
            @forelse($categories as $category)
                <div class="category-card animate-fadeInUp delay-{{ $loop->iteration }}"
                    onclick="window.location.href='/admin/categories/{{ $category->id }}/edit'">
                    <img src="https://images.unsplash.com/photo-1518002171953-a080ee817e1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="{{ $category->name }}">
                    <div class="category-content">
                        {{ $category->name }}
                    </div>
                </div>
            @empty
                <p>No categories found.</p>
            @endforelse
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="container">
        <h2 class="animate-fadeInUp" style="margin-bottom: 24px;">Latest Drops</h2>

        <div class="grid grid-3">
            @forelse($products as $product)
                <div class="card animate-fadeInUp delay-{{ min($loop->iteration, 8) }}">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image->image_path) }}" alt="{{ $product->name }}"
                            class="card-image">
                    @else
                        <div class="card-image"
                            style="display: flex; align-items: center; justify-content: center; font-size: 14px; color: #707072;">
                            No Image</div>
                    @endif
                    <div class="card-body">
                        <h4 class="card-title">{{ $product->name }}</h4>
                        <p>{{ Str::limit($product->description, 50) }}</p>
                        <p class="card-price" style="margin-top: 8px;">Rp
                            {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <div style="display: flex; gap: 8px; margin-top: 12px;">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                            </form>
                            <form action="{{ route('cart.buy-now', $product->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                <button type="submit" class="btn btn-secondary" style="width: 100%;">Buy Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p>No products available right now.</p>
            @endforelse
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