<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

abstract class PlaceholderController extends Controller
{
    public function index(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function create(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function store(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function import(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function export(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function bulkDestroy(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function edit(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function update(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }

    public function destroy(): never
    {
        abort(501, 'Chức năng này chưa được triển khai.');
    }
}
