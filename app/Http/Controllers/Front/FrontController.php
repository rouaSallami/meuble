<?php

namespace App\Http\Controllers\Front;

use App\Models\Post;
use App\Models\Testimonial;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $blogs = Post::latest()->take(3)->get();
        $testimonials = Testimonial::all();
        return view('front.page.index', compact('blogs', 'testimonials'));
    }

    public function shop()
    {
        return view('front.page.product');
    }

    public function about()
{
    $testimonials = Testimonial::all();
    return view('front.page.about_us', compact('testimonials'));
}

    public function services()
    {
        return view('front.page.help');
    }

    public function blog()
{
    $posts = Post::all();
    $testimonials = Testimonial::all(); // ← zid hadi
    return view('front.page.blog', compact('posts', 'testimonials'));
}

    public function contact()
    {
        return view('front.page.contact');
    }

    public function cart()
    {
        return view('front.page.thankyou');
    }

    public function checkout()
    {
        return view('front.page.index');
    }

    public function thankyou()
    {
        return view('front.page.thankyou');
    }
}