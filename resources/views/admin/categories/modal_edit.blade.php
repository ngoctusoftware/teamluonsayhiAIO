@foreach ($categories as $category)
    <div class="modal fade admin-modal" id="edit-category-{{ $category->id }}" tabindex="-1"
        aria-labelledby="edit-category-title-{{ $category->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST"
                action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT')
                <input type="hidden" name="_modal" value="edit-category-{{ $category->id }}">
                <header class="modal-header admin-modal-header">
                    <div>
                        <p class="admin-eyebrow">Danh mục</p>
                        <h2 id="edit-category-title-{{ $category->id }}">Cập nhật danh mục</h2>
                    </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"
                            aria-hidden="true">
                            <path d="m7 7 10 10M17 7 7 17" />
                        </svg></button>
                </header>
                <div class="modal-body admin-modal-body admin-form-grid">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="root_only"
                            id="root-only-{{ $category->id }}" value="1"
                            @checked(old('_modal') === 'edit-category-' . $category->id
                                ? old('root_only', false)
                                : $category->root_only)>
                        <label class="form-check-label" for="root-only-{{ $category->id }}">
                            Chỉ dành cho tài khoản Root
                        </label>
                    </div>
                    <br>
                    <label>Tên danh mục<input name="name"
                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('name', $category->name) : $category->name }}"
                            required maxlength="100"></label>
                    <label>Danh mục cha
                        <select name="parent_id">
                            <option value="">Không có danh mục cha</option>
                            @foreach ($parentCategories as $parentCategory)
                                @if ($parentCategory->id !== $category->id)
                                    <option value="{{ $parentCategory->id }}"
                                        @selected(old('_modal') === 'edit-category-' . $category->id
                                            ? (string) old('parent_id') === (string) $parentCategory->id
                                            : $category->parent_id === $parentCategory->id)>
                                        {{ $parentCategory->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @if (old('_modal') === 'edit-category-' . $category->id)
                            @error('parent_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        @endif
                    </label>
                    <label>Slug<input name="slug"
                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('slug', $category->slug) : $category->slug }}"
                            maxlength="100"></label>
                    @php($selectedIcon = old('_modal') === 'edit-category-' . $category->id ? old('icon', $category->icon) : $category->icon)
                    <label>Icon
                        <select name="icon">
                            <option value="">Không sử dụng icon</option>
                            @if (filled($selectedIcon) && !$iconOptions->contains($selectedIcon))
                                <option value="{{ $selectedIcon }}" selected>{{ $selectedIcon }} (không có trong thư viện)</option>
                            @endif
                            @foreach ($iconOptions as $iconName)
                                <option value="{{ $iconName }}" @selected($selectedIcon === $iconName)>
                                    {{ $iconName }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>Liên kết
                        <input name="link"
                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('link', $category->link) : $category->link }}"
                            maxlength="255" placeholder="https://example.com hoặc /duong-dan">
                    </label>
                </div>
                <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button"
                        data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Lưu thay
                        đổi</button></footer>
            </form>
        </div>
    </div>
@endforeach