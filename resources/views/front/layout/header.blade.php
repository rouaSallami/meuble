<!-- Start Header/Navigation -->
<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

    <div class="container">
        <a class="navbar-brand" href="{{ route('front.index') }}">Furni<span>.</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('front.index') }}">Home</a>
                </li>
                <li class="{{ Request::is('shop*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('front.shop') }}">Shop</a>
                </li>
                <li class="{{ Request::is('about*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('front.about_us') }}">About us</a>
                </li>
                <li class="{{ Request::is('services*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('front.services') }}">Services</a>
                </li>
                <li class="{{ Request::is('blog*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('front.blog') }}">Blog</a>
                </li>
                <li class="{{ Request::is('contact*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('front.contact') }}">Contact us</a>
                </li>
            </ul>

            <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
                @auth
                    {{-- Si l'utilisateur est connecté --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('front/furni-1.0.0/images/user.svg') }}" class="me-2">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    {{-- Si l'utilisateur n'est pas connecté --}}
                    <li>
                        <a class="nav-link" href="{{ route('login') }}">
                            <img src="{{ asset('front/furni-1.0.0/images/user.svg') }}" class="me-1"> Login
                        </a>
                    </li>
                @endauth

                <li><a class="nav-link" href="{{ route('front.cart') }}"><img src="{{ asset('front/furni-1.0.0/images/cart.svg') }}"></a></li>
            </ul>
        </div>
    </div>
        
</nav>
<!-- End Header/Navigation -->