<?php

namespace App\Http\Controllers;

use App\Models\Icon;

abstract class Controller
{
    /**
     * @return array<string, string>
     */
    protected function get_data_icon(): array
    {
        return Icon::query()
            ->orderBy('name')
            ->pluck('img_url', 'name')
            ->all();
    }
}
