@extends('layouts.layout')

@section('content')
    <section class="card p-4">
        <h1 class="h3">{{ $category->name }}</h1>
        <p class="mb-0">Nội dung danh mục này đang được cập nhật.</p>
    </section>
@endsection
