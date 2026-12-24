@extends('layouts.layout')

@push('styles')
    <link href="{{ asset('css/support.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $guides = [
            [
                'number' => '01',
                'title' => 'Tổng quan website Team Lượn',
                'image' => '001.jpg',
            ],
            [
                'number' => '02',
                'title' => 'Đăng nhập và nộp bài',
                'image' => '002.jpg',
            ],
            [
                'number' => '03',
                'title' => 'Kho học liệu, Mindmap và luyện tập',
                'image' => '003.jpg',
            ],
            [
                'number' => '04',
                'title' => 'Tiến độ, thông báo và quy chế 7–10–15',
                'image' => '004.jpg',
            ],
            [
                'number' => '05',
                'title' => 'Lịch đấu và chuẩn bị tranh biện',
                'image' => '005.jpg',
            ],
            [
                'number' => '06',
                'title' => 'Bảo mật tài khoản, học liệu và xử lý lỗi',
                'image' => '006.jpg',
            ],
        ];
    @endphp

    <span class="support-page-header mt-4">
        {!! $icons['help-circle'] !!}
        <h3 class="support-page-title">
            Hướng dẫn phụ huynh
        </h3>
    </span>

    <div class="row flex-nowrap support-summary-row">
        <div class="col mx-2 px-0">
           <p class="support-subtitle">Tổng hợp hướng dẫn ngắn gọn giúp phụ huynh đồng hành cùng con hiệu quả.</p>
        </div>
        <div class="col-auto px-0 mx-0 d-flex justify-content-end align-items-center">
            <header class="support-header">
                <div class="support-progress" aria-label="Tiến độ đọc hướng dẫn">
                    <span class="support-progress-label">Tiến độ đọc</span>
                    <strong><span id="supportReadCount">0</span>/<span>{{ count($guides) }}</span></strong>
                </div>
            </header>
        </div>
    </div>
    <div class="support-page my-3">

        <section class="support-grid" aria-label="Danh sách hướng dẫn">
            @foreach ($guides as $guide)
                <button type="button" class="support-guide-card" data-guide-index="{{ $loop->index }}"
                    aria-label="Mở hướng dẫn {{ $guide['number'] }}: {{ $guide['title'] }}">
                    <span class="support-card-read" aria-label="Đã đánh dấu đã đọc" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                            <path d="m5 12 4 4 10-10" />
                        </svg>
                    </span>
                    <span class="support-card-image">
                        <img src="{{ asset('img/supports/' . $guide['image']) }}"
                            alt="Bìa hướng dẫn {{ $guide['number'] }}: {{ $guide['title'] }}">
                    </span>
                    <span class="support-card-copy">
                        <span class="support-card-number">{{ $guide['number'] }} - {{ $guide['title'] }}</span>
                        {{-- <span class="support-card-title"></span> --}}
                        <span class="support-card-action">
                            Mở poster
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </span>
                    </span>
                </button>
            @endforeach
        </section>

        <section class="support-guideline-card" aria-labelledby="support-guideline-title">
            <h2 id="support-guideline-title" class="visually-hidden">Quy trình sử dụng website</h2>
            <ol class="support-guideline-list">
                <li><span>Đăng nhập bằng tài khoản ChatGPT gắn đúng Gmail phụ huynh được mời. Mỗi con có mã hồ sơ riêng.</span></li>
                <li><span>Mở biểu mẫu do Admin gửi hoặc chọn Google Forms trên trang nếu có. Điền một lần cho mỗi con. Kiểm tra từng suất tại Phòng trào của tôi sau khi Admin duyệt.</span></li>
                <li><span>Chọn hồ sơ và Unit. Đọc sách, hướng dẫn con làm bài trên giảng hoặc dùng Online Practice và Check Answers để đối chiếu.</span></li>
                <li><span>Mở Mindmap AI-N3. Mỗi vị trí chọn A hoặc N3. Mỗi vị trí chọn Agree, Disagree, Phụ huynh có thể trình chiếu trên TV để kết nối.</span></li>
                <li><span>Trên Mindmap, chọn Nộp link bài. Mỗi Unit có ba vị trí, mỗi vị trí chọn A hoặc N3. Có thể lưu từng link học liệu hoặc ba. Chỉ gửi liên kết có quyền xem phụ huynh. Website không nhận tệp video. Màu xanh ghi nhận bài đã nộp.</span></li>
                <li><span>Xem lịch đấu và nhận xét. Hệ thống nhắc ở ngày 7 và 10, khóa riêng suất ở ngày 15 nếu vẫn cần vị trí chưa nộp trong Unit đã mở. Mỗi Unit mở 7–10 và nhắc ở ngày 10. Sau đó tự khóa nếu Unit còn triều, ngày duyệt hoặc báo cáo mới nhất (mốc muộn nhất). Mở tài liệu không đặt lại bộ đếm.</span></li>
            </ol>
        </section>

        <section class="support-rights-card" aria-labelledby="support-rights-title">
            <h2 id="support-rights-title">Quyền riêng tư và học liệu</h2>
            <p>Chỉ phụ huynh quản lý tài khoản gia đình. Website dùng email và mật tài khoản ChatGPT để đối chiếu lời mời và xác định quyền truy cập.<br>Không gửi mật khẩu hay OTP. Dùng bí danh khi thử nghiệm. Không đưa dữ liệu thật của trẻ lên bản thử. Hồ sơ và bài đăng phục vụ quản lý tiến độ, chỉ gia đình và người được phân quyền mới được xem. Liên hệ Admin để điều chỉnh thông tin hoặc xử lý bất đồng ý.</p>
            <p>Nghiêm cấm sao chép, nhân bản hoặc phát tán trái phép mã nguồn và học liệu. Mindmap AI-N3 chỉ xem trực tuyến. Chỉ tải tài liệu được phép phân phối.</p>
        </section>
    </div>

    <div class="modal fade support-modal" id="supportGuideModal" tabindex="-1" aria-labelledby="supportModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header support-modal-header">
                    <h2 class="modal-title" id="supportModalTitle">
                        <span id="supportModalNumber">06</span> · <span id="supportModalTitleText">Bảo mật tài khoản, học
                            liệu và xử lý lỗi</span>
                    </h2>
                    <div class="support-modal-actions">
                        <button type="button" class="support-modal-read" id="supportModalRead">Đánh dấu đã đọc</button>
                        <button type="button" class="support-modal-close" data-bs-dismiss="modal" aria-label="Đóng">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                aria-hidden="true">
                                <path d="M5 5l14 14M19 5L5 19" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="support-modal-toolbar" aria-label="Điều khiển hướng dẫn">
                    <button type="button" class="support-modal-nav" id="supportModalPrevious">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Trước
                    </button>
                    <span class="support-modal-counter"><span id="supportModalCurrent">6</span> /
                        {{ count($guides) }}</span>
                    <button type="button" class="support-modal-nav" id="supportModalNext">
                        Sau
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                    <button type="button" class="support-modal-zoom" id="supportModalZoom" aria-pressed="false">
                        Phóng to
                    </button>
                </div>
                <div class="modal-body support-modal-body">
                    <div class="support-modal-image">
                        <img id="supportModalImage" src="{{ asset('img/supports/006.jpg') }}" alt="Hướng dẫn 06">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.supportGuides = @json($guides);
    </script>
@endsection

@push('scripts')
    <script src="{{ asset('js/support.js') }}" defer></script>
@endpush
