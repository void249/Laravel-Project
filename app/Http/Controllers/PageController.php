<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('index');
    }

    public function shop()
    {
        return view('shop');
    }

    public function why()
    {
        return view('why');
    }

    public function testimonial()
    {
        return view('testimonial');
    }

    public function contact()
    {
        return view('contact');
    }
}
