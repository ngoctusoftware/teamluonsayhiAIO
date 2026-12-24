<?php

namespace App\Http\Controllers\Sites;

use App\Http\Controllers\Controller;
use App\Models\Books;
use App\Models\Icon;

class HomeController extends Controller
{
    public function get_data_icon()
    {
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);

        return $iconRecords->pluck('img_url', 'name')->all();
    }

    public function index()
    {
        $icons = $this->get_data_icon();

        return view('site.home', compact('icons'));
    }

    public function support()
    {
        $icons = $this->get_data_icon();

        return view('site.support.index', compact('icons'));
    }

    public function books()
    {
        $icons = $this->get_data_icon();
        $books = Books::query()
            ->where('is_visible', true)
            ->orderByRaw("CASE WHEN category IS NULL OR category = '' THEN 1 ELSE 0 END")
            ->orderBy('category')
            ->orderBy('title')
            ->get();
        $groupedBooks = $books->groupBy(fn (Books $book): string => $book->category ?: 'Học liệu khác');

        return view('site.books.index', compact('icons', 'groupedBooks'));
    }
}
