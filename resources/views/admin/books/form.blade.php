@php
    $modalId = $book->exists ? 'edit-book-modal-'.$book->id : 'create-book-modal';
    $isActiveModal = old('_modal') === $modalId;
    $selectedCategory = $isActiveModal ? old('category', $book->category) : $book->category;
    $createdCategory = session('created_book_category');
@endphp

@once
    @push('styles')
        <style>
            .book-form-shell{overflow:hidden;border:1px solid #e8e1e8;border-radius:14px;background:#fff;box-shadow:0 16px 40px #29202b08}
            .book-form-shell-header{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid #efebef;background:linear-gradient(135deg,#fff1f7,#fffafd)}
            .book-form-shell-header h2{margin:0;color:#302b34;font-size:1.18rem}
            .book-form-grid{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:18px;padding:22px}
            .book-form-card{min-width:0}
            .book-fields{display:grid;grid-template-columns:1fr;gap:16px}
            .book-field{display:grid;gap:7px;color:#514a55;font-size:.8rem;font-weight:700}
            .book-field.full{grid-column:1/-1}
            .book-field input:not([type="checkbox"]):not([type="file"]),.book-field textarea,.book-field select{width:100%;min-height:41px;border:1px solid #e3dee4;border-radius:9px;background:#fff;padding:9px 11px;color:#38323d;font-size:.88rem;font-weight:500}
            .book-field textarea{resize:vertical;min-height:120px}
            .book-field input:focus,.book-field textarea:focus,.book-field select:focus{border-color:#cf8aae;outline:3px solid #f7e7f0}
            .book-category-control{display:grid;grid-template-columns:minmax(0,1fr) 41px;gap:8px;align-items:center}
            .book-category-control select{min-width:0}
            .book-category-add{display:grid;place-items:center;width:41px;height:41px;border:1px solid #e3dee4;border-radius:9px;background:#fff;color:#84274e;cursor:pointer}
            .book-category-add:hover{border-color:#cf8aae;background:#fff1f7}
            .book-category-add svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}
            .book-field input[type="checkbox"]{width:16px;height:16px;margin:0;accent-color:#84274e}
            .book-visible-option{display:inline-flex!important;grid-template-columns:auto 1fr!important;align-items:center;gap:9px!important;padding:10px 12px;border:1px solid #eee9ee;border-radius:9px;background:#fff}
            .book-preview-card{border:1px solid #eee9ee;border-radius:12px;background:#fcfafd;padding:16px;height:max-content}
            .book-preview-card > strong{color:#514a55;font-size:.8rem}
            .book-preview-stage{display:grid;place-items:center;min-height:300px;margin-top:12px;border-radius:10px;background:#f8f5f7;overflow:hidden}
            .book-preview-stage img{width:100%;max-height:320px;object-fit:cover}
            .book-preview-placeholder{display:grid;place-items:center;width:150px;height:210px;border-radius:8px;background:#fff;border:1px dashed #d8cfd6;color:#a39aa3;text-align:center;padding:20px}
            .book-preview-card input[type="file"]{width:100%;min-height:41px;padding:6px;border:1px solid #e3dee4;border-radius:9px;background:#fff;font-size:.76rem}
            @media(max-width:800px){.book-form-grid{grid-template-columns:1fr}.book-preview-card{order:-1}.book-preview-stage{min-height:220px}.book-preview-stage img{max-height:260px}}
            @media(max-width:600px){.book-fields{grid-template-columns:1fr}.book-field.full{grid-column:auto}.book-form-grid{padding:16px}.book-form-shell-header{padding:16px}}
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('click', event => {
                const trigger = event.target.closest('[data-book-category-trigger]');
                if (!trigger) {
                    return;
                }

                const sourceModal = document.getElementById('book-category-source-modal');
                if (sourceModal) {
                    sourceModal.value = trigger.dataset.bookModal;
                }
            });

            document.querySelectorAll('[data-book-cover-input]').forEach(input => {
                const form = input.closest('form');
                const stage = form?.querySelector('[data-book-preview-stage]');
                let previewUrl = null;

                if (!stage) {
                    return;
                }

                input.addEventListener('change', () => {
                    const file = input.files?.[0];
                    if (!file) {
                        return;
                    }

                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    }

                    previewUrl = URL.createObjectURL(file);
                    stage.replaceChildren();

                    const image = document.createElement('img');
                    image.src = previewUrl;
                    image.alt = 'Xem trước ảnh bìa';
                    stage.appendChild(image);
                });
            });
        </script>
    @endpush
@endonce

<div class="modal fade admin-modal" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}-heading" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <form class="modal-content admin-modal-content book-form-shell" method="POST" enctype="multipart/form-data"
            action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
            @csrf
            @if ($book->exists)
                @method('PUT')
            @endif
            <input type="hidden" name="_modal" value="{{ $modalId }}">

            <header class="modal-header admin-modal-header book-form-shell-header">
                <div>                    
                    <h2 class="fw-bold" id="{{ $modalId }}-heading">{{ $book->exists ? 'Chỉnh sửa học liệu' : 'Thêm mới học liệu' }}</h2>
                </div>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg>
                </button>
            </header>

            <div class="modal-body admin-modal-body book-form-grid">
                <div class="book-form-card">
                    @if ($isActiveModal && $errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="book-fields">
                        <label class="book-field" for="{{ $modalId }}-title">Tên học liệu *
                            <input type="text" id="{{ $modalId }}-title" name="title"
                                value="{{ $isActiveModal ? old('title', $book->title) : $book->title }}" required>
                        </label>
                        <label class="book-field" for="{{ $modalId }}-author">Tác giả *
                            <input type="text" id="{{ $modalId }}-author" name="author"
                                value="{{ $isActiveModal ? old('author', $book->author) : $book->author }}" required>
                        </label>
                        <div class="book-field">
                            <label for="{{ $modalId }}-category">Danh mục</label>
                            <span class="book-category-control">
                                <select id="{{ $modalId }}-category" name="category">
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach ($bookCategories as $bookCategory)
                                        <option value="{{ $bookCategory->name }}"
                                            @selected(
                                                (string) $selectedCategory === $bookCategory->name
                                                || (request()->query('modal') === $modalId && $createdCategory === $bookCategory->name)
                                            )>
                                            {{ $bookCategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="book-category-add" type="button" data-bs-toggle="modal"
                                    data-bs-target="#create-book-category-modal" data-book-category-trigger
                                    data-book-modal="{{ $modalId }}" aria-label="Thêm danh mục kho học liệu"
                                    title="Thêm danh mục">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                                </button>
                            </span>
                        </div>
                        <label class="book-field" for="{{ $modalId }}-isbn">ISBN
                            <input type="text" id="{{ $modalId }}-isbn" name="isbn"
                                value="{{ $isActiveModal ? old('isbn', $book->isbn) : $book->isbn }}">
                        </label>
                        <label class="book-field" for="{{ $modalId }}-price">Giá (VNĐ) *
                            <input type="number" id="{{ $modalId }}-price" name="price" min="0"
                                value="{{ $isActiveModal ? old('price', $book->price) : $book->price }}" required>
                        </label>
                        <label class="book-field" for="{{ $modalId }}-quantity">Số lượng *
                            <input type="number" id="{{ $modalId }}-quantity" name="quantity" min="0"
                                value="{{ $isActiveModal ? old('quantity', $book->quantity) : $book->quantity }}" required>
                        </label>
                        <label class="book-field full" for="{{ $modalId }}-description">Mô tả
                            <textarea id="{{ $modalId }}-description" name="description" rows="5">{{ $isActiveModal ? old('description', $book->description) : $book->description }}</textarea>
                        </label>
                        <label class="book-field full book-visible-option" for="{{ $modalId }}-is-visible">
                            <input type="checkbox" id="{{ $modalId }}-is-visible" name="is_visible" value="1"
                                @checked($isActiveModal ? old('is_visible', false) : $book->is_visible)>
                            <span>Hiển thị trong kho học liệu</span>
                        </label>
                    </div>
                </div>

                <aside class="book-preview-card">
                    <strong>Ảnh bìa</strong>
                    <div class="book-preview-stage" data-book-preview-stage>
                        @if ($book->cover)
                            <img src="{{ $book->coverUrl() }}" alt="Bìa hiện tại">
                        @else
                            <div class="book-preview-placeholder">Chưa có ảnh bìa</div>
                        @endif
                    </div>
                    <label class="book-field mt-3" for="{{ $modalId }}-cover">Tải ảnh (tối đa 2MB)
                        <input type="file" id="{{ $modalId }}-cover" name="cover" accept=".jpg,.jpeg,.png,.webp"
                            data-book-cover-input>
                    </label>
                </aside>
            </div>

            <footer class="modal-footer admin-modal-footer">
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                <button class="admin-primary-button" type="submit">{{ $book->exists ? 'Lưu thay đổi' : 'Tạo học liệu' }}</button>
            </footer>
        </form>
    </div>
</div>
