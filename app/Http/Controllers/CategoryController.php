<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Request $request, Category $category): View
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && $user->role?->categories()->whereKey($category->getKey())->exists(),
            403,
        );

        return view('category', ['category' => $category]);
    }
}
