<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $icons = $this->get_data_icon();

        return view('admin.dashboard', [
            'userCount' => User::query()->count(),
            'roleCount' => Role::query()->count(),
            'categoryCount' => Category::query()->count(),
            'icons' => $icons,
        ]);
    }
}
