{{-- Bản đồ, thông tin cơ sở và form đặt lịch, dùng chung cho Trang chủ và trang Liên hệ --}}
<div class="contact-grid">
    @include('layouts.section.client.branch.maps')

    <div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="apple-form-box" id="dat-lich">
            <h3 class="fw-bold mb-4 text-center">@lang('contact.form.heading')</h3>
            <div id="ajaxMessage" class="alert d-none mb-4" style="border-radius: 16px;" role="alert"></div>
            <form id="appointmentForm" action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="mb-4 position-relative">
                    <input type="text" class="apple-form-control w-100" name="name"
                        placeholder="@lang('contact.form.name')">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4 position-relative">
                        <input type="tel" class="apple-form-control w-100" name="phone"
                            placeholder="@lang('contact.form.phone')">
                    </div>
                    <div class="col-md-6 mb-4 position-relative">
                        <input type="text" id="appointmentDate" class="apple-form-control w-100" name="date" placeholder="Chọn ngày khám" required>
                    </div>
                </div>
                <div class="mb-4 position-relative">
                    <select name="branch" class="apple-form-control w-100">
                        <option value="" disabled selected>@lang('contact.form.select_branch')</option>
                        @include('layouts.section.client.branch.options')
                    </select>
                </div>
                <div class="mb-4 position-relative">
                    <textarea class="apple-form-control w-100" name="message" rows="3" placeholder="@lang('contact.form.message')"></textarea>
                </div>

                <button type="submit" id="submitBtn"
                    class="apple-btn-submit d-flex justify-content-center align-items-center gap-2">
                    <span>@lang('contact.form.submit_btn')</span>
                </button>
            </form>
        </div>
    </div>
</div>
