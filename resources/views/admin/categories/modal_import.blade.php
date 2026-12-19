<div class="modal fade admin-modal" id="import-categories-modal" tabindex="-1" aria-labelledby="import-categories-title"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.categories.import') }}"
            enctype="multipart/form-data">@csrf
            <input type="hidden" name="_modal" value="import-categories-modal">
            <header class="modal-header admin-modal-header">
                <div>
                    <p class="admin-eyebrow">CSV · tối đa 10 MB</p>
                    <h2 id="import-categories-title">Nhập danh mục</h2>
                </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"
                        aria-hidden="true">
                        <path d="m7 7 10 10M17 7 7 17" />
                    </svg></button>
            </header>
            <div class="modal-body admin-modal-body">
                <p class="admin-import-help">Cột bắt buộc: <code>name,slug,icon,position</code>. Cột
                    <code>link</code> và <code>root_only</code> tùy chọn (root_only nhận 0 hoặc 1). Danh mục có slug
                    trùng sẽ được cập nhật. Có thể để trống icon, link hoặc position.
                </p><label class="admin-file-input">Chọn tệp CSV<input type="file" name="file" accept=".csv,.txt"
                        required></label>
            </div>
            <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button"
                    data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Nhập dữ liệu</button></footer>
        </form>
    </div>
</div>