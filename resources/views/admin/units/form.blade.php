@php
    $modalId = $unit->exists ? 'edit-unit-modal-'.$unit->id : 'create-unit-modal';
    $isActiveModal = old('_modal') === $modalId;
    $wordsValue = $isActiveModal
        ? old('words', '[]')
        : json_encode($unit->words ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $pagesValue = $isActiveModal
        ? old('pages', '[]')
        : json_encode($unit->pages ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp

<div class="modal fade admin-modal" id="{{ $modalId }}" tabindex="-1"
    aria-labelledby="{{ $modalId }}-heading" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <form class="modal-content admin-modal-content" method="POST"
            action="{{ $unit->exists ? route('admin.units.update', $unit) : route('admin.units.store') }}">
            @csrf
            @if ($unit->exists)
                @method('PUT')
            @endif
            <input type="hidden" name="_modal" value="{{ $modalId }}">

            <header class="modal-header admin-modal-header">
                <h2 class="fw-bold" id="{{ $modalId }}-heading">{{ $unit->exists ? 'Chỉnh sửa unit' : 'Thêm unit' }}</h2>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">×</button>
            </header>

            <div class="modal-body admin-modal-body">
                @if ($isActiveModal && $errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="unit-modal-grid">
                    @if ($unit->exists)
                        <label class="unit-field" for="{{ $modalId }}-id">ID
                            <input id="{{ $modalId }}-id" type="text" value="{{ $unit->id }}" readonly>
                        </label>
                    @endif

                    <label class="unit-field" for="{{ $modalId }}-book">Book ID *
                        <select id="{{ $modalId }}-book" name="book_id" required>
                            <option value="">-- Chọn sách --</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    @selected((string) ($isActiveModal ? old('book_id', $unit->book_id) : $unit->book_id) === (string) $book->id)>
                                    {{ $book->id }} - {{ $book->title }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="unit-field" for="{{ $modalId }}-number">Number *
                        <input id="{{ $modalId }}-number" type="number" name="number" min="1" max="9999" required
                            value="{{ $isActiveModal ? old('number', $unit->number) : $unit->number }}">
                    </label>

                    <label class="unit-field unit-field-full" for="{{ $modalId }}-title">Title *
                        <input id="{{ $modalId }}-title" type="text" name="title" maxlength="255" required
                            value="{{ $isActiveModal ? old('title', $unit->title) : $unit->title }}">
                    </label>

                    <label class="unit-field unit-field-full" for="{{ $modalId }}-words">Words *
                        <textarea id="{{ $modalId }}-words" name="words" rows="6" required>{{ $wordsValue }}</textarea>
                        <small>JSON array, ví dụ: ["prefer", "applications"]</small>
                    </label>

                    <label class="unit-field unit-field-full" for="{{ $modalId }}-pages">Pages *
                        <textarea id="{{ $modalId }}-pages" name="pages" rows="6" required>{{ $pagesValue }}</textarea>
                        <small>JSON array, ví dụ: ["pages/1/00.webp", "pages/1/01.webp"]</small>
                    </label>

                    @if ($unit->exists)
                        <label class="unit-field" for="{{ $modalId }}-created-at">Created at
                            <input id="{{ $modalId }}-created-at" type="text"
                                value="{{ $unit->created_at?->format('Y-m-d H:i:s') }}" readonly>
                        </label>
                        <label class="unit-field" for="{{ $modalId }}-updated-at">Updated at
                            <input id="{{ $modalId }}-updated-at" type="text"
                                value="{{ $unit->updated_at?->format('Y-m-d H:i:s') }}" readonly>
                        </label>
                    @endif
                </div>
            </div>

            <footer class="modal-footer admin-modal-footer">
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                <button class="admin-primary-button" type="submit">{{ $unit->exists ? 'Lưu thay đổi' : 'Tạo unit' }}</button>
            </footer>
        </form>
    </div>
</div>
