<div class="modal fade admin-modal" id="create-category-modal" tabindex="-1" aria-labelledby="create-category-title"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <input type="hidden" name="_modal" value="create-category-modal">
            <header class="modal-header admin-modal-header">
                <div>
                    <h2 id="create-category-title fw-bold">Thêm danh mục</h2>
                </div>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"
                        aria-hidden="true">
                        <path d="m7 7 10 10M17 7 7 17" />
                    </svg></button>
            </header>
            <div class="modal-body admin-modal-body admin-form-grid">
                <label>Tên danh mục<input name="name"
                        value="{{ old('_modal') === 'create-category-modal' ? old('name') : '' }}" required
                        maxlength="100"></label>
                <label>Danh mục cha
                    <select name="parent_id">
                        <option value="">Không có danh mục cha</option>
                        @foreach ($parentCategories as $parentCategory)
                            <option value="{{ $parentCategory->id }}" @selected(old('_modal') === 'create-category-modal' && (string) old('parent_id') === (string) $parentCategory->id)>
                                {{ $parentCategory->name }}
                            </option>
                        @endforeach
                    </select>
                    @if (old('_modal') === 'create-category-modal')
                        @error('parent_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    @endif
                </label>
                <label>Slug
                    <input name="slug" value="{{ old('_modal') === 'create-category-modal' ? old('slug') : '' }}"
                        maxlength="100"></label>
                <label>Icon
                    <select name="icon">
                        <option value="">Không sử dụng icon</option>
                        @foreach ($iconOptions as $iconName)
                            <option value="{{ $iconName }}"
                                @selected(old('_modal') === 'create-category-modal' && old('icon') === $iconName)>
                                {{ $iconName }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>Liên kết
                    <input name="link" value="{{ old('_modal') === 'create-category-modal' ? old('link') : '' }}"
                        maxlength="255" placeholder="Nhập đường dẫn /duong-dan">
                </label>

                <label>
                    Dành cho
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="root_only" id="root-only-new" value="1"
                            @checked(old('_modal') === 'create-category-modal' && old('root_only'))>
                        <label class="form-check-label" for="root-only-new">
                            Tài khoản Root
                        </label>
                    </div>
                </label>


            </div>
            <footer class="modal-footer admin-modal-footer">
                <button class="admin-primary-button" type="submit">Tạo danh mục</button>
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
            </footer>
        </form>
    </div>
</div>