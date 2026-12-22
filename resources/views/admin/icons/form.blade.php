@extends('layouts.layout')

@section('content')
    <div class="ic">
        <div class="ic-bar">
            <h1>{{ $icon->exists ? 'Sửa biểu tượng' : 'Thêm biểu tượng' }}</h1>
            <a href="{{ route('admin.icons.index') }}" class="ic-btn clear">Quay lại</a>
        </div>

        <form method="POST"
            action="{{ $icon->exists ? route('admin.icons.update', $icon) : route('admin.icons.store') }}"
            class="ic-card ic-form-card">
            @csrf
            @if ($icon->exists)
                @method('PUT')
            @endif

            <div class="ic-field">
                <label for="name">Tên biểu tượng</label>
                <input id="name" name="name" type="text" maxlength="255" required
                    value="{{ old('name', $icon->name) }}" autocomplete="off">
                @error('name')
                    <p class="ic-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="ic-field">
                <label for="img_url">Mã SVG</label>
                <textarea id="img_url" name="img_url" rows="10" maxlength="20000" required
                    spellcheck="false">{{ old('img_url', $icon->img_url) }}</textarea>
                @error('img_url')
                    <p class="ic-error">{{ $message }}</p>
                @enderror
                <small>Dán mã SVG bắt đầu bằng thẻ &lt;svg&gt;.</small>
            </div>

            <div class="ic-actions">
                <button type="submit" class="ic-btn primary">Lưu biểu tượng</button>
                <a href="{{ route('admin.icons.index') }}" class="ic-btn">Hủy</a>
            </div>
        </form>
    </div>
@endsection
