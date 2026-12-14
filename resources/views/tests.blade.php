@extends('layouts.layout')
@section('content')
<h1>Bài kiểm tra</h1>
@foreach ($units as $unit)<p><a class="btn" href="{{ route('test', $unit) }}">Unit {{ $unit->number }}: {{ $unit->title }}</a></p>@endforeach
<h2>Lịch sử làm bài</h2>
@forelse ($attempts as $a)<p><a href="{{ route('result', $a) }}">Unit {{ $a->unit->number }}: {{ $a->score }}/{{ $a->total }} ({{ $a->created_at->format('d/m/Y H:i') }})</a></p>
@empty <p>Chưa có bài nộp.</p> @endforelse
@endsection
