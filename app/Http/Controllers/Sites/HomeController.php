<?php

namespace App\Http\Controllers\Sites;

use App\Http\Controllers\Controller;
use App\Models\Icon;

class HomeController extends Controller {
    public function get_data_icon() {
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        return $iconRecords->pluck('img_url', 'name')->all();
    }
    public function index()
    {
        $icons = $this->get_data_icon();
        return view('site.home',compact('icons'));
    }

    public function support()
    {
        $icons = $this->get_data_icon();
        return view('site.support.index', compact('icons'));
    }

    public function books()
    {
        $icons = $this->get_data_icon();
        return view('site.books.index');
    }
}
