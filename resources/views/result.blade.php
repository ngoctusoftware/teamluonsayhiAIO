@extends('layouts.layout')
@section('content')
<h1>Kết quả: {{ $attempt->score }}/{{ $attempt->total }}</h1><p>{{ $attempt->unit->title }}</p>
@foreach ($attempt->answers as $row)
    <div class="card p-3"><strong>{{ $loop->iteration }}. {{ $row['prompt'] }}</strong>
        <div @class(['text-success' => $row['ok'], 'text-danger' => ! $row['ok']])>{{ $row['ok'] ? 'Đúng' : 'Sai' }}. Em trả lời: {{ $row['given'] }}</div>
        @unless ($row['ok'])<div>Đáp án: {{ $row['right'] }}</div>@endunless
    </div>
@endforeach
<a class="btn" href="{{ route('units') }}">Về danh sách bài học</a>
@endsection
