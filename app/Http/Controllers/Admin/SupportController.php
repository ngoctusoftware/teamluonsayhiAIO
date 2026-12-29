<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Support;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        return view('admin.support.index', [
            'guides' => Support::query()
                ->search($search)
                ->ordered()
                ->paginate(12)
                ->withQueryString(),
            'search' => $search,
            'nextPosition' => (Support::query()->max('position') ?? 0) + 1,
            'icons' => $this->get_data_icon(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.support.index', [
            'open_modal' => 'create-support-modal',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'position' => ['required', 'integer', 'min:1', 'max:9999'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:10240'],
        ]);
        $validated['image_path'] = $this->storeImage($validated['image']);
        unset($validated['image']);

        Support::query()->create($validated);

        return redirect()->route('admin.support.index')->with('status', 'Đã thêm hướng dẫn.');
    }

    public function edit(Support $support): RedirectResponse
    {
        return redirect()->route('admin.support.index', [
            'open_modal' => 'edit-support-'.$support->getKey(),
        ]);
    }

    public function update(Request $request, Support $support): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'position' => ['required', 'integer', 'min:1', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:10240'],
        ]);
        $oldImagePath = $support->image_path;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->storeImage($validated['image']);
        }
        unset($validated['image']);

        $support->update($validated);

        if ($support->image_path !== $oldImagePath) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return redirect()->route('admin.support.index')->with('status', 'Đã cập nhật hướng dẫn.');
    }

    public function destroy(Support $support): RedirectResponse
    {
        $imagePath = $support->image_path;
        $support->delete();
        $this->deleteUploadedImage($imagePath);

        return redirect()->route('admin.support.index')->with('status', 'Đã xóa hướng dẫn.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', 'exists:supports,id'],
        ]);
        $guides = Support::query()->whereKey($validated['ids'])->get();

        foreach ($guides as $guide) {
            $this->deleteUploadedImage($guide->image_path);
        }

        $deletedCount = Support::query()->whereKey($validated['ids'])->delete();

        return redirect()->route('admin.support.index')
            ->with('status', 'Đã xóa '.$deletedCount.' hướng dẫn.');
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $guides = Support::query()
            ->search(trim($validated['search'] ?? ''))
            ->ordered()
            ->cursor();

        return AdminCsv::download('huong-dan.csv', ['title', 'image_path', 'position'], $guides->map(
            static fn (Support $guide): array => [$guide->title, $guide->image_path, $guide->position],
        ));
    }

    private function storeImage(UploadedFile $image): string
    {
        $directory = Storage::disk('public_assets')->path('img/support');

        if (! File::isDirectory($directory)) {
            File::ensureDirectoryExists($directory, 0775);
        }

        if (! File::isDirectory($directory) || ! File::chmod($directory, 0775)) {
            throw new RuntimeException('Unable to prepare the support image directory for upload.');
        }

        $path = $image->store('img/support', 'public_assets');

        if ($path === false) {
            throw ValidationException::withMessages([
                'image' => 'Không thể lưu ảnh hướng dẫn. Vui lòng thử lại.',
            ]);
        }

        return $path;
    }

    private function deleteUploadedImage(string $imagePath): void
    {
        if (str_starts_with($imagePath, 'img/support/')) {
            Storage::disk('public_assets')->delete('img/support/'.basename($imagePath));
        } elseif (str_starts_with($imagePath, 'support-guides/')) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
