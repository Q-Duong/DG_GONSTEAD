@extends('layouts.default_auth')
@section('admin_content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="panel">
        <div class="panel-heading">Xin chào {{ Auth::user()->name }}</div>
        <div class="panel-body">
            <a href="{{ route('admin.blog.index') }}" class="btn btn-primary">Quản lý bài viết</a>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-primary">Cảm nhận khách hàng</a>
        </div>
    </div>
@endsection
