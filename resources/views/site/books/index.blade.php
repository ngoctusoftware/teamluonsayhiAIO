@extends('layouts.layout')

@push('styles')
<style>
    .book-library{max-width:1180px;margin:0 auto;padding:24px 0 48px}
    .book-library-header{display:flex;align-items:end;justify-content:space-between;gap:16px;margin-bottom:28px}
    .book-library-header h1{margin:0;font-size:2rem;letter-spacing:-.04em;color:#302934}
    .book-library-header p{margin:6px 0 0;color:#817984}
    .book-library-total{border:1px solid #eadfe6;border-radius:999px;background:#fff;padding:8px 12px;color:#7d6572;font-size:.82rem;font-weight:800}
    .book-category{margin-top:30px}
    .book-category:first-of-type{margin-top:0}
    .book-category-title{display:flex;align-items:center;gap:10px;margin:0 0 14px;font-size:1.18rem;color:#3c3540}
    .book-category-title::before{content:"";width:4px;height:22px;border-radius:999px;background:#b50050}
    .book-category-title span{margin-left:auto;border-radius:999px;background:#f5edf1;color:#9a6c82;padding:4px 9px;font-size:.72rem}
    .book-library-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
    .book-library-card{display:flex;flex-direction:column;overflow:hidden;border:1px solid #ebe5e9;border-radius:14px;background:#fff;box-shadow:0 10px 28px rgba(70,48,65,.07);transition:transform .18s ease,box-shadow .18s ease}
    .book-library-card:hover{transform:translateY(-3px);box-shadow:0 16px 36px rgba(70,48,65,.12)}
    .book-library-cover{position:relative;aspect-ratio:4/5;background:#f4edf1;overflow:hidden}
    .book-library-cover img{width:100%;height:100%;object-fit:cover}
    .book-library-placeholder{display:grid;place-items:center;width:100%;height:100%;color:#c7aeb9;font-size:2.8rem;font-weight:900}
    .book-library-body{display:flex;flex-direction:column;gap:8px;flex:1;padding:14px}
    .book-library-name{margin:0;font-size:.95rem;line-height:1.35;color:#3a333d}
    .book-library-meta{display:flex;justify-content:space-between;gap:8px;color:#918692;font-size:.76rem}
    .book-library-description{display:-webkit-box;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2;min-height:38px;margin:0;color:#77707a;font-size:.78rem;line-height:1.55}
    .book-library-actions{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:auto;padding-top:4px}
    .book-library-action{display:grid;place-items:center;min-height:38px;border:1px solid #eadfe5;border-radius:8px;background:#fff;color:#6d5a66;font-size:.78rem;font-weight:800;text-decoration:none}
    .book-library-action.primary{border-color:#b50050;background:#b50050;color:#fff}
    .book-library-empty{grid-column:1/-1;border:1px dashed #ddd3da;border-radius:12px;padding:48px;text-align:center;color:#817984;background:#fff}
    @media(max-width:1000px){.book-library-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:720px){.book-library{padding:16px 0 36px}.book-library-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.book-library-header{align-items:flex-start}.book-library-header h1{font-size:1.55rem}}
    @media(max-width:430px){.book-library-grid{grid-template-columns:1fr}.book-library-header{flex-direction:column}.book-library-actions{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<span class="support-page-header">
    {!! $icons['receipt'] ?? '' !!}
    <h3 class="support-page-title fw-bold">KHO HỌC LIỆU</h3>
</span>

<main class="book-library">
    <header class="book-library-header">
        <div>
            <h1>Kho học liệu</h1>
            <p>Khám phá tài liệu và bộ sách được xây dựng cho từng nhóm học tập.</p>
        </div>
        <span class="book-library-total">{{ $groupedBooks->flatten()->count() }} học liệu</span>
    </header>

    @forelse ($groupedBooks as $categoryName => $categoryBooks)
        <section class="book-category">
            <h2 class="book-category-title">{{ $categoryName }}<span>{{ $categoryBooks->count() }} cuốn</span></h2>
            <div class="book-library-grid">
                @foreach ($categoryBooks as $book)
                    <article class="book-library-card">
                        <div class="book-library-cover">
                            @if ($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" alt="Bìa {{ $book->title }}">
                            @else
                                <span class="book-library-placeholder" aria-hidden="true">{{ mb_substr($book->title, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="book-library-body">
                            <h3 class="book-library-name">{{ $book->title }}</h3>
                            <div class="book-library-meta">
                                <span>{{ $book->author }}</span>
                                @if ($book->isbn)<span>{{ $book->isbn }}</span>@endif
                            </div>
                            @if ($book->description)
                                <p class="book-library-description">{{ $book->description }}</p>
                            @endif
                            <div class="book-library-actions">
                                <span class="book-library-action primary">Xem học liệu</span>
                                <span class="book-library-action">{{ $book->price ? number_format($book->price,0,'.',',').' ₫' : 'Miễn phí' }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="book-library-grid">
            <div class="book-library-empty">Chưa có học liệu đang được hiển thị.</div>
        </div>
    @endforelse
</main>
@endsection
