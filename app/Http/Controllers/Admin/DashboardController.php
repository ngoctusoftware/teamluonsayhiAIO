<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Icon;
use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        $icons = $iconRecords->pluck('img_url', 'name')->all();                
        return view('admin.dashboard', [
            'userCount' => User::query()->count(),
            'roleCount' => Role::query()->count(),
            'categoryCount' => Category::query()->count(),
            'icons' => $icons,
        ]);
    }
}
