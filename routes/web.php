<?php

use App\Http\Controllers\Front\FrontController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TestimonialController;
use App\Models\Post;
use App\Models\Testimonial;

Route::controller(FrontController::class)->group(function () {
    Route::get('/', 'index')->name('front.index');
    Route::get('/shop', 'shop')->name('front.shop');
    Route::get('/about', 'about')->name('front.about_us');
    Route::get('/services', 'services')->name('front.services');
    Route::get('/blog', 'blog')->name('front.blog');
    Route::get('/contact', 'contact')->name('front.contact');
    Route::get('/cart', 'cart')->name('front.cart');
    Route::get('/checkout', 'checkout')->name('front.checkout');
    Route::get('/thank-you', 'thankyou')->name('front.thankyou');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $postsCount = Post::count();
        $testimonialsCount = Testimonial::count();
        return view('back.dashboard.index', compact('postsCount', 'testimonialsCount'));
    })->name('dashboard');

    Route::resource('articles', PostController::class);
    Route::resource('temoignages', TestimonialController::class);
});

require __DIR__.'/auth.php';