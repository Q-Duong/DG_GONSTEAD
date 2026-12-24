<aside>
    <div id="sidebar" class="nav-collapse">
        <!-- sidebar menu start-->
        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <li>
                    <a class="{{ request()->routeIs('admin.dashboard.index') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard.index') }}">
                        <i class="far fa-chart-bar"></i>
                        <span>Trang chủ admin</span>
                    </a>
                </li>
                <li class="sub-menu">
                    <a class="{{ request()->routeIs('admin.blog.index') || request()->routeIs('admin.blog.create') || request()->routeIs('admin.blog.edit') ? 'active' : '' }}"
                        href="javascript:;">
                        <i class="fab fa-blogger-b"></i>
                        <span>Quản lý bài viết</span>
                    </a>
                    <ul class="sub">
                        <li>
                            <a class="{{ request()->routeIs('admin.blog.create') ? 'active' : '' }}"
                                href="{{ route('admin.blog.create') }}">
                                <i class="far fa-plus-square"></i> Thêm bài viết
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('admin.blog.index') ? 'active' : '' }}"
                                href="{{ route('admin.blog.index') }}">
                                <i class="far fa-list-alt"></i> Danh sách bài viết
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"
                        href="{{ route('admin.testimonials.index') }}">
                        <i class="far fa-comments"></i>
                        <span>Cảm nhận khách hàng</span>
                    </a>
                </li>
            </ul>
            <!-- sidebar menu end-->
        </div>
    </div>
</aside>
