@extends('layouts.default_auth')
@push('css')
    <link rel="stylesheet" href="{{ versionResource('assets/css/support/pagination.css') }}" type="text/css" as="style" />
    <link rel="stylesheet" href="{{ versionResource('assets/css/support/accountant.css') }}" type="text/css" as="style" />
@endpush
@section('admin_content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-agile-info">
        <div class="panel-heading">
            Liệt kê bài viết
        </div>
        <div class="table-responsive table-content">
            <div id="table-scroll" class="table-scroll">
                <table class="table" style="width: 100%; min-width: 0;">
                    <thead>
                        <tr class="section-title">
                            <th>Tên bài viết</th>
                            <th>Hình ảnh</th>
                            <th style="width:60px;">Quản lý</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($getAllBlog as $key => $blog)
                            <tr>
                                <td>{{ $blog->blog_title }}</td>
                                <td>
                                    @if ($blog->blog_image)
                                        <img src="{{ asset('storage/' . $blog->blog_image) }}" alt="" style="max-width: 120px;">
                                    @endif
                                </td>
                                <td class="management">
                                    <a href="{{ route('admin.blog.edit', $blog->id) }}" class="management-btn"><i
                                            class="bi bi-pencil text-success"></i>
                                    </a>
                                    <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST">
                                        @method('delete')
                                        @csrf
                                        <button onclick="return confirm('Bạn có chắc muốn xóa bài viết?')"
                                            class="management-btn button-submit">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @include('layouts.section.admin.pagination_showing_current', [
            'items' => $getAllBlog,
        ])
        {{ $getAllBlog->links('pagination::custom') }}
    </div>
@endsection
