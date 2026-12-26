@extends('layouts.layout')

@section('content')
    <div class="modal fade" id="admin-access-denied-modal" tabindex="-1"
        aria-labelledby="admin-access-denied-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="admin-access-denied-title">Truy cập bị từ chối</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    Bạn không có quyền vào hệ thống này
                </div>
                <div class="modal-footer">
                    <a class="btn btn-primary" href="{{ route('site.home') }}">Về trang chủ</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('admin-access-denied-modal');
            window.bootstrap.Modal.getOrCreateInstance(modal).show();
        });
    </script>
@endsection
