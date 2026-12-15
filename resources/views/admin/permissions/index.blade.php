@extends('layouts.layout')

@section('content')
    <section class="admin-page">
        <div class="admin-page-header">
            <div><p class="admin-eyebrow">Quản trị</p><h1>Quản lý phân quyền</h1></div>
        </div>

        <div class="admin-permission-list">
            @foreach ($roles as $role)
                <form class="admin-permission-card" method="POST" action="{{ route('admin.permissions.update', $role) }}">
                    @csrf @method('PATCH')
                    <div class="admin-permission-header">
                        <div><strong>{{ $role->name }}</strong><code>{{ $role->slug }}</code></div>
                        <button class="admin-primary-button" type="submit">Lưu phân quyền</button>
                    </div>
                    <div class="admin-permission-grid">
                        @foreach ($categories as $category)
                            <label class="admin-checkbox">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked($role->categories->contains($category->id))>
                                <span>{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </form>
            @endforeach
        </div>
    </section>
@endsection
