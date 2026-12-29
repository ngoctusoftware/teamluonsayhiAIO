<div class="modal fade admin-modal" id="create-book-category-modal" tabindex="-1"
    aria-labelledby="create-book-category-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.books.categories.store') }}">
            @csrf
            <input type="hidden" name="_book_modal" id="book-category-source-modal"
                value="{{ old('_book_modal', 'create-book-modal') }}">
            <input type="hidden" name="_modal" value="create-book-category-modal">
            <header class="modal-header admin-modal-header">
                <div>
                    <h2 id="create-book-category-title">Thêm danh mục kho học liệu</h2>
                </div>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="m7 7 10 10M17 7 7 17" />
                    </svg>
                </button>
            </header>
            <div class="modal-body admin-modal-body admin-form-grid">
                @if (old('_modal') === 'create-book-category-modal' && $errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <label class="book-field" for="book-category-name">Tên danh mục *
                    <input type="text" id="book-category-name" name="name"
                        value="{{ old('_modal') === 'create-book-category-modal' ? old('name') : '' }}"
                        maxlength="100" required>
                </label>
            </div>
            <footer class="modal-footer admin-modal-footer">
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                <button class="admin-primary-button" type="submit">Tạo danh mục</button>
            </footer>
        </form>
    </div>
</div>
