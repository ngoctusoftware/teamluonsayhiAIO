@extends('layouts.layout')
@section('title', 'Quản lý Units')

@push('styles')
    <style>
        .unit-filter-card {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        .unit-filter-card .unit-filter-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: end;
            gap: 8px;
        }
        .unit-filter-card .unit-filter-actions > * {
            width: 100%;
            min-height: 40px;
        }
        .unit-modal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .unit-modal-grid .unit-field-full {
            grid-column: 1 / -1;
        }
        .unit-modal-grid .unit-field {
            display: grid;
            gap: 6px;
            color: #756e79;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .unit-modal-grid .unit-field input,
        .unit-modal-grid .unit-field select,
        .unit-modal-grid .unit-field textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ded7dc;
            border-radius: 5px;
            background: #fff;
            padding: 8px 10px;
            color: #302b34;
        }
        .unit-modal-grid .unit-field input,
        .unit-modal-grid .unit-field select {
            min-height: 40px;
        }
        .unit-modal-grid .unit-field textarea {
            min-height: 110px;
            resize: vertical;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        .unit-modal-grid .unit-field input[readonly] {
            background: #f7f5f7;
            color: #77717b;
        }
        .unit-modal-grid .unit-field small {
            color: #8c8690;
            font-weight: 500;
        }
        .unit-toolbar-desktop,
        .unit-toolbar-mobile {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .unit-toolbar-mobile {
            display: none;
        }
        .unit-add-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            padding: 0;
        }
        .unit-add-icon svg,
        .unit-toolbar-mobile > .dropdown > button svg,
        .unit-toolbar-mobile-menu svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .unit-toolbar-mobile-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .unit-toolbar-mobile-menu .dropdown-item.is-danger {
            color: #b42318;
        }
        @media (max-width: 967px) {
            .unit-filter-card {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .unit-toolbar-desktop {
                display: none;
            }
            .unit-toolbar-mobile {
                display: flex;
            }
        }
        @media (max-width: 680px) {
            .unit-filter-card {
                grid-template-columns: minmax(0, 1fr);
            }
            .unit-filter-card .unit-filter-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 680px) {
            .unit-modal-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
@endpush

@section('content')
<section class="admin-page admin-list-page" data-bulk-delete data-bulk-label="unit">
    <form id="bulk-units-form" method="POST" action="{{ route('admin.units.bulk-destroy') }}"
        data-confirm-delete="Xóa các unit đã chọn?">
        @csrf
        @method('DELETE')
    </form>

    <header class="admin-page-header">
        <h1><strong>QUẢN LÝ UNITS</strong></h1>
        <div class="admin-toolbar">
            <div class="unit-toolbar-desktop">
                <button class="admin-secondary-button is-danger" type="submit" form="bulk-units-form"
                    data-bulk-delete-button disabled>
                    Xóa đã chọn
                </button>
                <a class="admin-secondary-button" href="{{ route('admin.units.export', request()->query()) }}">Export</a>
                <button class="admin-secondary-button" type="button" data-bs-toggle="modal"
                    data-bs-target="#import-units-modal">Import</button>
                <a class="admin-primary-button unit-add-icon" href="{{ route('admin.units.create') }}"
                    aria-label="Thêm unit" title="Thêm unit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                </a>
            </div>
            <div class="dropdown unit-toolbar-mobile">
                <button class="admin-secondary-button" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" aria-label="Thao tác quản lý units" title="Thao tác khác">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="5" r="1.5" fill="currentColor" stroke="none" />
                        <circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none" />
                        <circle cx="12" cy="19" r="1.5" fill="currentColor" stroke="none" />
                    </svg>
                </button>
                <div class="dropdown-menu dropdown-menu-end unit-toolbar-mobile-menu">
                    <a class="dropdown-item" href="{{ route('admin.units.create') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                        Thêm mới
                    </a>
                    <button class="dropdown-item" type="button" data-bs-toggle="modal"
                        data-bs-target="#import-units-modal">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                        Import
                    </button>
                    <a class="dropdown-item" href="{{ route('admin.units.export', request()->query()) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                        Export
                    </a>
                    <button class="dropdown-item is-danger" type="submit" form="bulk-units-form"
                        data-bulk-delete-button disabled>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                        Xóa nhiều bản ghi
                    </button>
                </div>
            </div>
        </div>
    </header>

    <form class="admin-filter-card unit-filter-card" method="GET" action="{{ route('admin.units.index') }}">
        <label>Tìm kiếm
            <input type="search" name="q" value="{{ $keyword }}" placeholder="Tiêu đề hoặc số unit">
        </label>
        <label>Sách
            <select name="book_id">
                <option value="">Tất cả sách</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" @selected((string) request('book_id') === (string) $book->id)>
                        {{ $book->title }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>Sắp xếp
            <select name="sort">
                <option value="number" @selected(request('sort', 'number') === 'number')>Theo số unit</option>
                <option value="title" @selected(request('sort') === 'title')>Theo tiêu đề</option>
                <option value="latest" @selected(request('sort') === 'latest')>Mới nhất</option>
            </select>
        </label>
        <div class="unit-filter-actions">
            <button class="admin-primary-button" type="submit">Tìm kiếm</button>
            <a class="admin-secondary-button" href="{{ route('admin.units.index') }}">Xóa bộ lọc</a>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="admin-table-card">
        <div class="admin-table-meta">
            <span>{{ $units->total() }} unit</span>
            <span>Trang {{ $units->currentPage() }}/{{ max($units->lastPage(), 1) }}</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="admin-select-column"><input type="checkbox" data-bulk-select-all aria-label="Chọn tất cả unit"></th>
                        <th>Sách</th>
                        <th>Số</th>
                        <th>Tiêu đề</th>
                        <th>Từ vựng</th>
                        <th>Trang</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $unit)
                        <tr>
                            <td class="admin-select-column">
                                <input type="checkbox" name="ids[]" value="{{ $unit->id }}" form="bulk-units-form"
                                    data-bulk-checkbox aria-label="Chọn unit {{ $unit->number }}">
                            </td>
                            <td>{{ $unit->book?->title ?: 'Không xác định' }}</td>
                            <td>{{ $unit->number }}</td>
                            <td><strong>{{ $unit->title }}</strong></td>
                            <td>{{ count($unit->words ?? []) }}</td>
                            <td>{{ count($unit->pages ?? []) }}</td>
                            <td>
                                <div class="admin-actions">
                                    <button class="admin-icon-button" type="button" data-bs-toggle="modal"
                                        data-bs-target="#edit-unit-modal-{{ $unit->id }}" title="Sửa"
                                        aria-label="Sửa unit {{ $unit->number }}">
                                        Sửa
                                    </button>
                                    <form method="POST" action="{{ route('admin.units.destroy', $unit) }}"
                                        data-confirm-delete="Xóa unit này?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-icon-button is-danger" type="submit" title="Xóa"
                                            aria-label="Xóa unit {{ $unit->number }}">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-5">Không tìm thấy unit phù hợp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">{{ $units->links('pagination::bootstrap-5') }}</div>
</section>

@include('admin.units.form', ['unit' => $newUnit])
@foreach ($units as $unit)
    @include('admin.units.form', ['unit' => $unit])
@endforeach
@if ($modalUnit && !$units->getCollection()->contains('id', $modalUnit->id))
    @include('admin.units.form', ['unit' => $modalUnit])
@endif

<div class="modal fade admin-modal" id="import-units-modal" tabindex="-1"
    aria-labelledby="import-units-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content admin-modal-content" method="POST"
            action="{{ route('admin.units.import') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_modal" value="import-units-modal">
            <header class="modal-header admin-modal-header">
                <h2 id="import-units-title" class="fw-bold">Nhập units từ CSV</h2>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">×</button>
            </header>
            <div class="modal-body admin-modal-body">
                <p class="text-muted mb-3">
                    Cột bắt buộc: <code>Mã sách, Số unit, Tiêu đề, Từ vựng, Trang</code>.
                    Dữ liệu <code>Từ vựng</code> và <code>Trang</code> phải là mảng JSON.
                    Unit trùng <code>Mã sách + Số unit</code> sẽ được cập nhật.
                </p>
                <a class="admin-secondary-button mb-3" href="{{ route('admin.units.import-template') }}">
                    Tải mẫu nhập units
                </a>
                <label class="unit-field">Chọn tệp CSV
                    <input type="file" name="file" accept=".csv,.txt" required>
                </label>
                @error('file')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <footer class="modal-footer admin-modal-footer">
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                <button class="admin-primary-button" type="submit">Nhập dữ liệu</button>
            </footer>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @if (($errors->any() && filled(old('_modal'))) || request()->filled('modal'))
        <script>
            window.addEventListener('load', () => {
                const modal = document.getElementById(@json(old('_modal') ?: request()->query('modal')));
                if (window.bootstrap && modal) {
                    window.bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
    <script>
    (() => {
        const all = document.querySelector('[data-bulk-select-all]');
        const buttons = [...document.querySelectorAll('[data-bulk-delete-button]')];
        const checks = [...document.querySelectorAll('[data-bulk-checkbox]')];
        const sync = () => {
            const selected = checks.filter(check => check.checked).length;
            buttons.forEach(button => { button.disabled = selected === 0; });
            if (all) all.checked = checks.length > 0 && selected === checks.length;
        };
        all?.addEventListener('change', () => {
            checks.forEach(check => { check.checked = all.checked; });
            sync();
        });
        checks.forEach(check => check.addEventListener('change', sync));
        sync();
    })();
    </script>
@endpush
