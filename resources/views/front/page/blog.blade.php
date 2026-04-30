@extends('front.layout.layout')

@section('title','Blog')
@section('front_content')


<!-- Start Hero Section -->
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Blog</h1>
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


<!-- Start Blog Section -->
<div class="blog-section">
    <div class="container">
        <div class="row">

            @foreach($posts as $post)
            <div class="col-12 col-sm-6 col-md-4 mb-5">
                <div class="post-entry">
                    <a href="#" class="post-thumbnail">
                        <img src="{{ asset('images/'.$post->image) }}" alt="Image" class="img-fluid">
                    </a>
                    <div class="post-content-entry">
                        <h3><a href="#">{{ $post->title }}</a></h3>
                        <div class="meta">
                            <span>by <a href="#">{{ $post->author }}</a></span>
                            <span>on <a href="#">{{ $post->created_at->format('M d, Y') }}</a></span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
<!-- End Blog Section -->


@include('front.section.testimonial')


@endsection