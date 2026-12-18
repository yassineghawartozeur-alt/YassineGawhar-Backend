<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Testimonial;

class FrontController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        $testimonials = Testimonial::latest()->get();
        return view('front.home', compact('posts', 'testimonials'));
    }

    public function about()
    {
        $posts = Post::latest()->get();
        $testimonials = Testimonial::latest()->get();
        return view('front.about', compact('posts', 'testimonials'));
    }

    public function services()
    {
        $posts = Post::latest()->get();
        $testimonials = Testimonial::latest()->get();
        return view('front.services', compact('posts', 'testimonials'));
    }

    public function blog()
    {
        $posts = Post::latest()->get();
        $testimonials = Testimonial::latest()->get();
        return view('front.blog', compact('posts', 'testimonials'));
    }

    public function contact()
    {
        return view('front.contact');
    }
}