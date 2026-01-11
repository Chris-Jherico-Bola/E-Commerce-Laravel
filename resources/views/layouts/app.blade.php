<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CoreFive Gadgets - Premium tech products and accessories">
    <meta name="keywords" content="gadgets, electronics, products">
    <meta name="author" content="CoreFive Gadgets">
    <meta property="og:title" content="CoreFive Gadgets">
    <meta property="og:description" content="Discover premium products for your business and lifestyle">
    <meta property="og:type" content="website">
    <title>@yield('title', 'CoreFive Gadgets - Shop Premium Tech Products')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90' fill='%23ffd900'>⚙</text></svg>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">CoreFive Gadgets</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact.index') }}">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Cart</a></li>
                    @auth
                        <li class="nav-item d-flex align-items-center me-2">
                            <span class="navbar-text small">Hello, {{ Auth::user()->first_name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light nav-link px-3">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <button class="btn btn-sm btn-outline-light nav-link" id="navLoginBtn" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© 2025 CoreFive Gadgets</p>
    </footer>

    <!-- Auth Modals -->
    @guest
        @include('auth.modals')
    @endguest

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Toast notification -->
    <script src="{{ asset('js/toast.js') }}"></script>
    
    @stack('scripts')
    <script>
        // Expose auth state to frontend and provide helper to show login modal
        window.isAuthenticated = @json(Auth::check());
        function showLoginModal() {
            const el = document.getElementById('loginModal');
            if (el) {
                const bs = new bootstrap.Modal(el);
                bs.show();
                return true;
            }
            // fallback: redirect to login route
            try { window.location.href = '{{ route('login') }}'; } catch(e) { window.location.href = '/login'; }
            return false;
        }
    </script>
</body>
</html>
