{{-- Thanh gọi và đặt lịch cố định cuối màn hình, chỉ hiện trên điện thoại --}}
@php($hotline = __('contact.info.branch_1.phones')[0])
<div class="mobile-cta">
    <a href="tel:{{ str_replace(' ', '', $hotline) }}" class="brand-btn brand-btn-outline">
        <i class="bi bi-telephone-fill" aria-hidden="true"></i> {{ $hotline }}
    </a>
    <a href="{{ request()->routeIs('home.index', 'contact.index') ? '' : route('contact.index') }}#dat-lich" class="brand-btn">
        <i class="bi bi-calendar-check" aria-hidden="true"></i> @lang('master_pages.button.book')
    </a>
</div>
