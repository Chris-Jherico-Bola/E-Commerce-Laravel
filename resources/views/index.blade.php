@extends('layouts.app')

@section('title', 'E-Shop - Welcome')

@section('content')
    <!-- HERO -->
    <header class="site-hero text-center text-white py-5" style="background: linear-gradient(135deg, #06131a 0%, #1a3a52 100%);">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Welcome to CoreFive Gadgets</h1>
            <p class="lead mb-4">Discover premium products for your business and lifestyle</p>
            <a href="#featured-products" class="btn btn-warning btn-lg">Shop Now</a>
        </div>
    </header>

    <!-- CATEGORIES -->
    <section class="py-4 bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0" style="font-weight:700;">Shop by Category</h3>
                <a href="#featured-products" class="text-muted small">See featured →</a>
            </div>
            <div class="row g-3 justify-content-center">
                <div class="col-6 col-md-4">
                    <a href="#" class="text-decoration-none category-card d-block text-center p-3 rounded">
                        <i class="fas fa-mobile-screen fa-2x mb-2"></i>
                        <div class="small fw-semibold">Phones</div>
                    </a>
                </div>
                <div class="col-6 col-md-4">
                    <a href="#" class="text-decoration-none category-card d-block text-center p-3 rounded">
                        <i class="fas fa-laptop fa-2x mb-2"></i>
                        <div class="small fw-semibold">Computing</div>
                    </a>
                </div>
                <div class="col-6 col-md-4">
                    <a href="#" class="text-decoration-none category-card d-block text-center p-3 rounded">
                        <i class="fas fa-mouse fa-2x mb-2"></i>
                        <div class="small fw-semibold">Accessories</div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section class="py-5" id="featured-products">
        <div class="container">
            <h2 class="text-center mb-2" style="font-size: 2.5rem; font-weight: 700;">Featured Products</h2>
            <p class="text-center text-muted mb-3">Handpicked gadgets and accessories for tech enthusiasts</p>
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-md-4">
                        <div class="card h-100 position-relative">
                                <div class="card-img-wrapper position-relative overflow-hidden" style="height: 280px; background-color: #f8f9fa;">
                                <img src="{{ $product->image_url }}" class="card-img-top w-100 h-100" alt="{{ $product->product_name }}" style="object-fit: contain; padding: 10px;">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2" style="font-weight: 600;">
                                    <a href="#" class="text-decoration-none text-dark">{{ $product->product_name }}</a>
                                </h5>
                                <p class="card-text mb-3" style="font-size: 1.05rem; font-weight: 600; color: #28a745;">₱{{ number_format($product->price, 0) }}</p>
                                <div class="card-actions mt-auto">
                                    <a href="#" class="btn btn-outline-secondary w-100 mb-2 view-product" data-product='@json($product)' title="View product details"><i class="fas fa-eye"></i> View</a>
                                    <a href="#" class="btn btn-primary w-100 add-to-cart" data-product-id="{{ $product->product_id }}" title="Add to your cart"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No products available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ABOUT & NEWSLETTER -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h3 style="font-weight:700;">About CoreFive Gadgets</h3>
                    <p class="text-muted">CoreFive Gadgets curates the best tech and accessories with competitive prices and reliable service. We carefully select products that bring value and performance.</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-outline-secondary">Contact Us</a>
                </div>
                <div class="col-md-6">
                    <div class="card p-4 shadow-sm">
                        <h5 class="mb-3">Join our newsletter</h5>
                        <p class="text-muted small">Get product launches and exclusive offers — 1 email a week.</p>
                        <form id="newsletterForm" onsubmit="event.preventDefault(); NewsletterSignup();">
                            <div class="input-group">
                                <input id="newsletterEmail" type="email" class="form-control" placeholder="you@example.com" required>
                                <button class="btn btn-primary" type="submit">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product View Modal -->
    <div class="modal fade" id="productViewModal" tabindex="-1" aria-labelledby="productModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="productModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="pvImage" src="" class="product-img" alt="Product">
                    </div>
                    <p id="pvDesc" class="mt-3 text-muted"></p>
                    <h4 id="pvPrice" class="text-success mt-3" style="font-size: 1.5rem; font-weight: 700;"></h4>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="pvAddBtn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                    <button type="button" class="btn btn-success" id="pvBuyBtn"><i class="fas fa-bolt"></i> Buy Now</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/cart.js') }}"></script>
        <script src="{{ asset('js/products.js') }}"></script>
        <script>
            function NewsletterSignup() {
                const email = document.getElementById('newsletterEmail').value || '';
                if (!email) return;
                if (window.Toast && window.Toast.show) {
                    window.Toast.show('Thanks — we will send updates to ' + email, { duration: 3000 });
                } else {
                    alert('Thanks — we will send updates to ' + email);
                }
                document.getElementById('newsletterEmail').value = '';
            }
        </script>
    @endpush
@endsection
