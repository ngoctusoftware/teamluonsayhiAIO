@extends('layouts.layout')
@section('content')
<span class="tag">Unit {{ sprintf('%02d', $unit->number) }}</span><h1>{{ $unit->title }}</h1>
<p>Từ vựng: {{ implode(', ', $unit->words) }}</p>
<section class="card p-3">
    @foreach ($unit->pages as $page)<img class="source-scan" loading="lazy" src="{{ asset($page) }}" alt="Trang {{ $loop->iteration }}">@endforeach
</section>
<form class="card p-4" method="post" action="{{ route('complete', $unit) }}">@csrf
    <label for="writing" class="form-label">Lập luận của em</label>
    <textarea id="writing" name="writing" class="form-control mb-3" rows="8" maxlength="12000">{{ old('writing', $progress->writing) }}</textarea>
    <div class="d-flex gap-2"><button class="ghost" name="save">Lưu bài viết</button><button name="done">Đã hoàn thành, làm kiểm tra</button></div>
</form>
@endsection
