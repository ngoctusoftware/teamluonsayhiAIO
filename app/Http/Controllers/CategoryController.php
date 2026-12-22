<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Icon;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller {
    public function show(Request $request, Category $category): View
    {
        $user = $request->user();
        $icon = Icon::all()->pluck("name","id")->toArray();        
        abort_unless(
            $user instanceof User && $user->role?->visibleCategories()->whereKey($category->getKey())->exists(),
            403,
        );

        return view('category', ['category' => $category]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['required', 'integer', 'distinct', 'exists:categories,id'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User && $user->role, 403);

        $sidebarCategoryIds = $user->role->visibleCategories()
            ->orderBy('categories.position')
            ->orderBy('categories.id')
            ->pluck('categories.id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $categoryIds = array_map('intval', $validated['category_ids']);
        sort($categoryIds);
        $availableCategoryIds = $sidebarCategoryIds;
        sort($availableCategoryIds);

        abort_unless(
            $categoryIds === $availableCategoryIds,
            422,
            'Danh sách danh mục không khớp với thanh điều hướng.',
        );

        DB::transaction(function () use ($validated): void {
            foreach (array_map('intval', $validated['category_ids']) as $position => $categoryId) {
                Category::query()->whereKey($categoryId)->update([
                    'position' => $position + 1,
                ]);
            }
        });

        return response()->json(['status' => 'ok']);
    }
}
