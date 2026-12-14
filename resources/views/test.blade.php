@extends('layouts.layout')
@section('content')
<h1>Kiểm tra: {{ $unit->title }}</h1>
<p>Từ vựng: {{ implode(', ', collect($unit->words)->sort()->all()) }}</p>
<form method="post" action="{{ route('submit', $unit) }}">@csrf
@foreach ($unit->questions as $q)
    <fieldset class="card p-3"><legend class="fs-6">{{ $loop->iteration }}. {{ $q->prompt }}</legend>
    @if ($q->choices)
        @foreach ($q->choices as $i => $choice)<label class="d-block"><input type="radio" name="a[{{ $q->id }}]" value="{{ $i }}" required> {{ $choice }}</label>@endforeach
    @else
        <input class="form-control" name="a[{{ $q->id }}]" autocomplete="off" required>
    @endif
    </fieldset>
@endforeach
    <button>Nộp bài</button>
</form>
@endsection
