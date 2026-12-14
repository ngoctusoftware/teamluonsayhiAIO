@extends('layouts.layout')
@section('content')
    @foreach ($books as $book)
        <form class="card p-4" method="post" action="{{ route('choose', $book->id) }}">@csrf<h2>{{ $book->title }}</h2>
            <button>Chọn sách này</button></form>
    @endforeach
@endsection