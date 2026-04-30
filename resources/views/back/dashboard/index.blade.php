@extends('back.layout.layout')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Tableau de Bord</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Accueil</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4">
        <!-- Articles Card -->
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1" style="opacity: 0.8;">Articles</h6>
                            <h2 class="display-5 fw-bold mb-0">{{ $postsCount }}</h2>
                        </div>
                        <div class="icon-shape bg-white text-primary rounded-circle p-3">
                            <i class="bi bi-file-earmark-text fs-2"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('articles.index') }}" class="text-white text-decoration-none small">
                            Gérer les articles <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials Card -->
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm bg-success text-white h-100 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1" style="opacity: 0.8;">Témoignages</h6>
                            <h2 class="display-5 fw-bold mb-0">{{ $testimonialsCount }}</h2>
                        </div>
                        <div class="icon-shape bg-white text-success rounded-circle p-3">
                            <i class="bi bi-chat-quote fs-2"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('temoignages.index') }}" class="text-white text-decoration-none small">
                            Gérer les témoignages <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Optionnel : petit effet au survol des cartes */
    .transition-hover {
        transition: transform 0.2s ease-in-out;
    }
    .transition-hover:hover {
        transform: translateY(-5px);
    }
    .icon-shape {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection