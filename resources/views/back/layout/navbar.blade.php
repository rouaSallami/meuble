<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; height: 100vh; position: fixed;">
    
    <!-- Header / Brand -->
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">Dashboard</span>
    </a>
    
    <hr>

    <!-- Navigation Links -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'text-white' }}">
                <i class="bi bi-house-door me-2"></i> Home
            </a>
        </li>
        <li>
            <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : 'text-white' }}">
                <i class="bi bi-journal-text me-2"></i> Gestion des articles
            </a>
        </li>
        <li>
            <a href="{{ route('temoignages.index') }}" class="nav-link {{ request()->routeIs('temoignages.*') ? 'active' : 'text-white' }}">
                <i class="bi bi-chat-quote me-2"></i> Gestion des Témoignages
            </a>
        </li>
    </ul>

    <hr>

    <!-- User Info & Logout -->
    <div class="dropdown">
        <div class="mb-2 ps-2 text-secondary" style="font-size: 0.85rem;">
            Connecté en tant que : <br>
            <strong class="text-white">{{ Auth::user()->name }}</strong>
        </div>
        
        <form action="{{ route('logout') }}" method="POST" class="d-grid">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm text-start">
                <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

