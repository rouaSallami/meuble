@extends('front.layout.layout')

@section('title', 'About Us')
@section('front_content')

    <!-- Start Hero Section -->
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>About Us</h1>
                    <p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>
                    <p>
                        <!-- Utilisation des routes nommées définies précédemment -->
                        <a href="{{ route('front.shop') }}" class="btn btn-secondary me-2">Shop Now</a>
                        <a href="{{ route('front.blog') }}" class="btn btn-white-outline">Explore</a>
                    </p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap">
                    <!-- Correction du chemin de l'image basé sur image_0d37be.png -->
                    <img src="{{ asset('front/furni-1.0.0/images/couch.png') }}" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Hero Section -->
    @include('front.section.why_choose_us')
    @include('front.section.team')
    @include('front.section.testimonial')

@endsection