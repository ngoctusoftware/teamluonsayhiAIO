@extends('layouts.layout')
@section('content')
<h1>Nhận xét</h1>
@foreach ($attempts as $a)
    <form class="card p-3" method="post" action="{{ url('comments') }}">@csrf
        <a href="{{ route('result', $a) }}">{{ $a->user->name }}, Unit {{ $a->unit->number }}: {{ $a->score }}/{{ $a->total }}</a>
        <input type="hidden" name="attempt_id" value="{{ $a->id }}">
        <textarea class="form-control my-2" name="body" required></textarea><button>Gửi nhận xét</button>
    </form>
@endforeach
@forelse ($comments as $c)<div class="card p-3"><strong>{{ $c->unit?->title }}</strong>{{ $c->body }}</div>
@empty <p>Chưa có nhận xét.</p> @endforelse
@endsection
