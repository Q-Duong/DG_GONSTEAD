@extends('layouts.default')
@section('title', __('legal.seo.title'))
@section('seo_description', __('legal.seo.description'))
@push('css')
    <style>
        .license-filter {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 36px;
        }

        .license-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .license-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .license-card[hidden] {
            display: none;
        }

        .license-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.08);
        }

        .license-thumb {
            position: relative;
            display: block;
            aspect-ratio: 16 / 11;
            overflow: hidden;
            background: #f5f5f7;
        }

        .license-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .license-zoom {
            position: absolute;
            right: 12px;
            bottom: 12px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            color: var(--brand);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
        }

        .license-body {
            padding: 22px 24px 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .license-branch {
            align-self: flex-start;
            background: rgba(29, 79, 177, 0.08);
            color: var(--brand);
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
            padding: 4px 12px;
            margin-bottom: 12px;
        }

        .license-body h3 {
            font-size: 20px;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .license-name {
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .license-meta {
            margin: auto 0 0;
            font-size: 14px;
        }

        .license-meta div {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 2px 12px;
            border-top: 1px solid var(--border-color);
            padding: 9px 0;
        }

        .license-meta dt {
            color: var(--p-color);
            font-weight: 400;
        }

        .license-meta dd {
            color: #1d1d1f;
            font-weight: 600;
            margin: 0;
        }

        .license-commit {
            background: var(--section-bg-color);
            border-radius: 24px;
            margin-top: 48px;
            padding: 40px;
            text-align: center;
        }

        .license-commit p {
            max-width: 720px;
            margin: 0 auto 28px;
        }

        .license-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .license-stats strong {
            display: block;
            color: var(--brand);
            font-size: 36px;
            line-height: 1.2;
        }

        .license-stats span {
            color: var(--p-color);
            font-size: 15px;
        }

        #licenseModal .modal-content {
            border: 0;
            border-radius: 20px;
            overflow: hidden;
        }

        #licenseModal .modal-title {
            font-size: 18px;
            letter-spacing: 0;
        }

        #licenseModal .modal-body {
            padding: 0;
            overflow: auto;
        }

        #licenseModal img {
            display: block;
            width: 100%;
            height: auto;
        }

        @media (max-width: 991px) {
            .license-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .license-filter {
                gap: 8px;
                margin-bottom: 24px;
            }

            .license-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .license-body {
                padding: 18px 18px 12px;
            }

            .license-commit {
                margin-top: 28px;
                padding: 28px 18px;
            }

            .license-stats {
                gap: 8px;
            }

            .license-stats strong {
                font-size: 26px;
            }

            .license-stats span {
                font-size: 13px;
                display: block;
                line-height: 1.4;
            }

            /* Cho phép kéo ngang để đọc rõ chữ trên giấy phép */
            #licenseModal img {
                width: 760px;
                max-width: none;
            }
        }
    </style>
@endpush

@php
    // Mỗi giấy phép: khóa trong resources/lang/{vn,en}/legal.php, cơ sở, ảnh
    $licenses = [
        ['medical', 'hcm', 'CDHA_GPHD.jpg'],
        ['medical2', 'hcm', 'YHCT-GPHD-HCM.jpg'],
        ['medical3', 'hcm', 'PHCN_GPHD.jpg'],
        ['medical4', 'hn', 'GPHĐ-CSĐA-DG-HN.jpg'],
        ['medical5', 'hn', 'GPHĐ-KCB-DG-HN.jpg'],
        ['medical6', 'ld', 'PHCN-GPHD-LD.jpg'],
        ['medical7', 'dn', 'CDHA-GPHD-DN.jpg'],
        ['medical8', 'dn', 'YHCT-GPHD-DN.jpg'],
    ];
    $licenseBranches = array_unique(array_column($licenses, 1));
    $licenseText = fn($key) => trim(str_replace('&nbsp;', ' ', __("legal.$key")));
@endphp

@section('content')
    <section class="page-header-section section-padding section-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 mx-auto text-center">
                    <h2 class="mb-3">@lang('legal.header.title')</h2>
                    <p class="text-muted mb-0">@lang('legal.header.desc')</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="license-filter" role="group" aria-label="@lang('legal.filter.label')">
                <button type="button" class="pill-tab" data-branch="all" aria-pressed="true">@lang('legal.filter.all') ({{ count($licenses) }})</button>
                @foreach ($licenseBranches as $branch)
                    <button type="button" class="pill-tab" data-branch="{{ $branch }}" aria-pressed="false">@lang("legal.filter.$branch")</button>
                @endforeach
            </div>

            <div class="license-grid">
                @foreach ($licenses as [$key, $branch, $image])
                    @php($caption = $licenseText("$key.scope_val") . ' - ' . __("legal.filter.$branch"))
                    <article class="license-card" data-branch="{{ $branch }}">
                        <a class="license-thumb" href="{{ asset('assets/client/images/legal/' . $image) }}" target="_blank"
                            data-caption="{{ $caption }}" aria-label="@lang('legal.filter.zoom'): {{ $caption }}">
                            <img src="{{ asset('assets/client/images/legal/' . $image) }}" loading="lazy"
                                alt="@lang('legal.medical.title') - {{ $caption }}">
                            <span class="license-zoom" aria-hidden="true"><i class="bi bi-zoom-in"></i></span>
                        </a>
                        <div class="license-body">
                            <span class="license-branch">@lang("legal.header.title_$branch")</span>
                            <h3>{{ $licenseText("$key.scope_val") }}</h3>
                            <p class="license-name">{{ $licenseText("$key.medical_name_val") }}</p>
                            <dl class="license-meta">
                                <div>
                                    <dt>{{ rtrim(__("legal.$key.license_no"), ':') }}</dt>
                                    <dd>{{ $licenseText("$key.license_val") }}</dd>
                                </div>
                                <div>
                                    <dt>{{ rtrim(__("legal.$key.date"), ':') }}</dt>
                                    <dd>{{ $licenseText("$key.date_val") }}</dd>
                                </div>
                            </dl>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="license-commit">
                <p>@lang('legal.medical.commit')</p>
                <div class="license-stats">
                    @foreach ([1, 2, 3] as $i)
                        <div>
                            <strong>@lang("legal.medical.stat{$i}_num")</strong>
                            <span>@lang("legal.medical.stat{$i}_text")</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="licenseModal" tabindex="-1" aria-labelledby="licenseModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="licenseModalTitle"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('legal.filter.close')"></button>
                </div>
                <div class="modal-body"><img alt=""></div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        (function() {
            var tabs = document.querySelectorAll('.license-filter .pill-tab');
            var cards = document.querySelectorAll('.license-card');
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    tabs.forEach(function(t) {
                        t.setAttribute('aria-pressed', t === tab);
                    });
                    cards.forEach(function(card) {
                        card.hidden = tab.dataset.branch !== 'all' && card.dataset.branch !== tab.dataset.branch;
                    });
                });
            });

            var modalEl = document.getElementById('licenseModal');
            document.querySelectorAll('.license-thumb').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
                    e.preventDefault();
                    var img = modalEl.querySelector('.modal-body img');
                    img.src = link.href;
                    img.alt = link.dataset.caption;
                    modalEl.querySelector('.modal-title').textContent = link.dataset.caption;
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                });
            });
        })();
    </script>
@endpush
