<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    // Trang chủ
    public function home()
    {
        return view('home');
    }

    // Trang dự án
    public function projects()
    {
        return view('projects');
    }

    // Trang liên hệ
    public function contact()
    {
        return view('contact');
    }
}
