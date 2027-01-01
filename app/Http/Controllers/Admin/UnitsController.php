<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Books;
use App\Models\Unit;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UnitsController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'book_id' => ['nullable', 'integer', Rule::exists('books', 'id')],
            'sort' => ['nullable', Rule::in(['number', 'title', 'latest'])],
        ]);

        $keyword = trim($validated['q'] ?? '');
        $query = Unit::query()
            ->with('book')
            ->when($keyword !== '', fn ($query) => $query
                ->where(fn ($query) => $query
                    ->where('title', 'like', '%'.$keyword.'%')
                    ->orWhere('number', 'like', '%'.$keyword.'%')))
            ->when(! empty($validated['book_id']), fn ($query) => $query->where('book_id', $validated['book_id']));

        $query = match ($validated['sort'] ?? 'number') {
            'title' => $query->orderBy('title'),
            'latest' => $query->latest('id'),
            default => $query->orderBy('book_id')->orderBy('number'),
        };

        $units = $query->paginate(15)->withQueryString();
        $modalUnit = null;
        $modal = $request->query('modal');

        if (is_string($modal) && preg_match('/\Aedit-unit-modal-(\d+)\z/', $modal, $matches) === 1) {
            $modalUnit = Unit::with('book')->find($matches[1]);
        }

        return view('admin.units.index', [
            'units' => $units,
            'books' => Books::query()->orderBy('title')->get(),
            'keyword' => $keyword,
            'newUnit' => new Unit,
            'modalUnit' => $modalUnit,
            'icons' => $this->get_data_icon(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.units.index', ['modal' => 'create-unit-modal']);
    }

    public function store(Request $request): RedirectResponse
    {
        Unit::query()->create($this->validatedData($request));

        return redirect()->route('admin.units.index')->with('success', 'Đã thêm unit.');
    }

    public function edit(Unit $unit): RedirectResponse
    {
        return redirect()->route('admin.units.index', ['modal' => 'edit-unit-modal-'.$unit->id]);
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $unit->update($this->validatedData($request, $unit));

        return redirect()->route('admin.units.index')->with('success', 'Đã cập nhật unit.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $unit->delete();

        return back()->with('success', 'Đã xóa unit.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', Rule::exists('units', 'id')],
        ]);
        $count = Unit::query()->whereKey($validated['ids'])->delete();

        return back()->with('success', "Đã xóa {$count} unit.");
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'book_id' => ['nullable', 'integer', Rule::exists('books', 'id')],
        ]);

        $keyword = trim($validated['q'] ?? '');
        $units = Unit::query()
            ->with('book')
            ->when($keyword !== '', fn ($query) => $query
                ->where(fn ($query) => $query
                    ->where('title', 'like', '%'.$keyword.'%')
                    ->orWhere('number', 'like', '%'.$keyword.'%')))
            ->when(! empty($validated['book_id']), fn ($query) => $query->where('book_id', $validated['book_id']))
            ->orderBy('book_id')
            ->orderBy('number')
            ->cursor();

        return AdminCsv::download('units.csv', ['book', 'number', 'title', 'words', 'pages'], $units->map(
            static fn (Unit $unit): array => [
                $unit->book?->title ?? '',
                $unit->number,
                $unit->title,
                json_encode($unit->words ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                json_encode($unit->pages ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ],
        ));
    }

    public function importTemplate(): StreamedResponse
    {
        return AdminCsv::download('mau-nhap-units.csv', [
            'Mã sách', 'Số unit', 'Tiêu đề', 'Từ vựng', 'Trang',
        ], []);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:10240'],
        ]);
        $rows = AdminCsv::parse($validated['file'], [
            'book_id', 'number', 'title', 'words', 'pages',
        ], [
            'book_id' => ['book_id', 'book', 'Mã sách', 'mã sách'],
            'number' => ['number', 'Số unit', 'số unit'],
            'title' => ['title', 'Tiêu đề', 'tiêu đề'],
            'words' => ['words', 'Từ vựng', 'từ vựng'],
            'pages' => ['pages', 'Trang', 'trang'],
        ]);
        $validatedRows = [];
        $errors = [];
        $seenKeys = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $key = $row['book_id'].'|'.$row['number'];

            if (isset($seenKeys[$key])) {
                $errors[] = "Dòng {$line}: book_id và số unit bị lặp trong tệp.";

                continue;
            }

            $seenKeys[$key] = true;
            $validator = Validator::make($row, [
                'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
                'number' => ['required', 'integer', 'min:1', 'max:9999'],
                'title' => ['required', 'string', 'max:255'],
                'words' => ['required', 'string'],
                'pages' => ['required', 'string'],
            ]);

            if ($validator->fails()) {
                $errors[] = "Dòng {$line}: ".$validator->errors()->first();

                continue;
            }

            try {
                $row['words'] = $this->decodeList($row['words'], 'words');
                $row['pages'] = $this->decodeList($row['pages'], 'pages');
            } catch (ValidationException $exception) {
                $messages = $exception->errors();
                $errors[] = "Dòng {$line}: ".($messages['words'][0]
                    ?? $messages['pages'][0]
                    ?? 'Danh sách JSON không hợp lệ.');

                continue;
            }

            $validatedRows[] = $validator->validated();
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => implode(' ', $errors)]);
        }

        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as $row) {
                $row['words'] = json_decode((string) $row['words'], true, 512, JSON_THROW_ON_ERROR);
                $row['pages'] = json_decode((string) $row['pages'], true, 512, JSON_THROW_ON_ERROR);

                Unit::query()->updateOrCreate([
                    'book_id' => (int) $row['book_id'],
                    'number' => (int) $row['number'],
                ], [
                    'title' => $row['title'],
                    'words' => $row['words'],
                    'pages' => $row['pages'],
                ]);
            }
        });

        return redirect()->route('admin.units.index')->with(
            'success',
            'Đã nhập '.count($validatedRows).' unit.',
        );
    }

    /**
     * @return array{book_id:int,number:int,title:string,words:list<string>,pages:list<string>}
     */
    private function validatedData(Request $request, ?Unit $unit = null): array
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            'number' => ['required', 'integer', 'min:1', 'max:9999'],
            'title' => ['required', 'string', 'max:255'],
            'words' => ['required', 'string'],
            'pages' => ['required', 'string'],
            '_modal' => ['nullable', 'string'],
        ]);

        $words = $this->decodeList($validated['words'], 'words');
        $pages = $this->decodeList($validated['pages'], 'pages');

        $existing = Unit::query()
            ->where('book_id', $validated['book_id'])
            ->where('number', $validated['number']);

        if ($unit !== null) {
            $existing->whereKeyNot($unit->getKey());
        }

        if ($existing->exists()) {
            throw ValidationException::withMessages([
                'number' => 'Số unit này đã tồn tại trong sách.',
            ]);
        }

        return [
            'book_id' => (int) $validated['book_id'],
            'number' => (int) $validated['number'],
            'title' => trim($validated['title']),
            'words' => $words,
            'pages' => $pages,
        ];
    }

    /**
     * @return list<string>
     */
    private function decodeList(string $value, string $field): array
    {
        try {
            $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw ValidationException::withMessages([
                $field => 'Vui lòng nhập danh sách JSON hợp lệ.',
            ]);
        }

        if (! is_array($decoded) || array_values($decoded) !== $decoded
            || array_filter($decoded, static fn ($item): bool => ! is_string($item) || trim($item) === '') !== []) {
            throw ValidationException::withMessages([
                $field => 'Danh sách phải là một mảng JSON các chuỗi không rỗng.',
            ]);
        }

        return array_map(static fn (string $item): string => trim($item), $decoded);
    }
}
