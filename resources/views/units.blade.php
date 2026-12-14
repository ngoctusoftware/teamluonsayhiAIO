@extends('layouts.layout')
@section('content')
<h1>Hành trình</h1>
<p>Đã hoàn thành {{ $done->intersect($units->pluck('id'))->count() }}/{{ $units->count() }} bài</p>
<div class="grid">
@foreach ($units as $unit)
    <article class="card"><span class="tag">Unit {{ sprintf('%02d', $unit->number) }}</span><h2>{{ $unit->title }}</h2>
        <a class="btn" href="{{ route('lesson', $unit) }}">{{ $done->contains($unit->id) ? 'Học lại' : 'Vào học' }}</a></article>
@endforeach
</div>
@endsection
