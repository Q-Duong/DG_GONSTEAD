{{-- Bài báo viết về phòng khám, dùng chung cho Trang chủ và trang Tin tức. Chữ nằm ở lang/{vn,en}/master_pages.php, mục home_blog --}}
<div class="press-grid">
    @foreach ([
        ['news2', 'medium-shot-2.jpg', '2026-03-24', 'https://phapluatcuocsong.com/dg-gonstead-va-su-menh-phuc-hoi-cot-song-khong-xam-lan-a87734.html'],
        ['news1', 'medium-shot-1.jpg', '2026-02-28', 'https://suckhoevacongdong.com/dao-anh-dung-nguoi-xay-nen-mong-cho-dieu-tri-cot-song-chuan-muc-tai-viet-namhtml-4877.html'],
    ] as [$key, $image, $date, $url])
        <a href="{{ $url }}" target="_blank" rel="noopener" class="press-card">
            <span class="press-photo"><img src="{{ asset('assets/client/images/news/' . $image) }}" loading="lazy"
                    alt="@lang("master_pages.home_blog.$key.img_alt")"></span>
            <span class="press-body">
                <span class="press-source">@lang("master_pages.home_blog.$key.body")</span>
                <h3>@lang("master_pages.home_blog.$key.title")</h3>
                <span class="press-foot">
                    <time datetime="{{ $date }}">{{ date('d/m/Y', strtotime($date)) }}</time>
                    <span class="press-more">@lang('master_pages.button.read_article') <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></span>
                </span>
            </span>
        </a>
    @endforeach
</div>
