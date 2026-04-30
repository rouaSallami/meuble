<!-- Start Blog Section -->
<div class="blog-section">
    <div class="container">

        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title">Recent Blog</h2>
            </div>
            <div class="col-md-6 text-start text-md-end">
                <a href="{{ route('front.blog') }}" class="more">View All Posts</a>
            </div>
        </div>

        <div class="row">
            @foreach($blogs as $post)
            <div class="col-12 col-sm-6 col-md-4 mb-4">
                <div class="post-entry">
                    <a href="#" class="post-thumbnail">
                        <img src="{{ asset('images/'.$post->image) }}" class="img-fluid">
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