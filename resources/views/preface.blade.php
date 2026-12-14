@extends('layouts.layout')
@section('content')
<section class="hero welcome-hero">
    <div>
        <h1>Debate All in One</h1>
        <p>Khám phá sách, luyện nói và theo dõi hành trình học tập cùng Team Lượn.</p>
        <a class="btn" href="{{ route('books') }}">Chọn sách</a>
    </div>
    <aside class="welcome-feature">
        <strong>THINK • SPEAK • GROW</strong>
        <h2>Cùng học Debate</h2>
        <p>Rèn từ vựng, xây dựng lập luận và tự tin trình bày ý tưởng.</p>
    </aside>
</section>

<section class="announcement-section" aria-labelledby="announcement-heading">
    <h2 id="announcement-heading">Bảng tin chung</h2>
    <div class="card announcement-card">
        <p>Chọn một cuốn sách để xem học liệu và bắt đầu bài học. Tiến độ của bạn được lưu trong tài khoản.</p>
    </div>
</section>

<section class="card p-4 preface-content">
    <h2>What is debate?</h2>
    <div>{!! nl2br(e($preface ?? 'Nội dung Lời nói đầu chưa được nhập (cột books.preface).')) !!}</div>
</section>
@endsection
