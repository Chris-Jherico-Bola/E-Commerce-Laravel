@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')
    @if(!Auth::check())
        @include('auth.modals')
    @endif

    <main class="container py-5 content-with-footer">
        <div class="row">
            <!-- Items list -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Shopping Cart</h4>
                        <p class="text-muted">Review your items.</p>

                        <div id="cartItems" class="list-group">
                            <!-- cart items render here by javascript -->
                        </div>

                        <div class="d-flex justify-content-start align-items-center mt-4">
                            <a id="continueShoppingBtn" href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary btn-continue">← Continue shopping</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-4">
                <div class="card card-summary">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <ul id="summaryList" class="list-unstyled mb-3">
                            <!-- summary lines injected by javascript -->
                        </ul>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong id="cartSubtotal">₱0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping</span>
                            <span class="muted">Calculated at checkout</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="h6">Total</span>
                            <strong id="cartTotal" class="h5">₱0</strong>
                        </div>

                        <a id="checkoutSummaryBtn" href="{{ Auth::check() ? route('checkout.index') : '#' }}" class="btn btn-success w-100" @if(!Auth::check()) onclick="event.preventDefault(); showLoginModal();" @endif>Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script src="{{ asset('js/cart.js') }}"></script>
        @if(!Auth::check())
        <script>
            function showLoginModal() {
                const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            }
        </script>
        @endif
    @endpush
@endsection
