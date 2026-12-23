<?php

namespace App\Http\Controllers\Sites;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('site.home');
    }

    public function support()
    {
        return view('site.support.index');
    }
}
