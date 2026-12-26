<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/admin" class="brand-link">
        <span class="brand-text font-weight-light">Admin Manager</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar custom-scroll-bar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class='bx bx-user-circle'></i>
            </div>
            <div class="info">
                <?php if (user_logined()) { ?>
                    <a class="d-block">
                        <?= user_logined()['name'] ?>
                    </a>
                    <a href="/admin/logout" class="flex items-center">
                        <i class='bx bx-log-out'></i>
                    </a>
                <?php } ?>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item menu-open">
                    <a href="/admin" class="nav-link <?= (uri_string() === 'admin' || uri_string() === 'admin/') ? 'active' : '' ?>">
                        <i class='nav-icon bx bxs-dashboard'></i>
                        <p>
                            Tài nguyên chung
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/admin/categories"
                                class="nav-link <?= check_route_name(['admin/categories']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bxs-grid'></i>
                                <p>Danh mục sản phẩm</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/products"
                                class="nav-link <?= check_route_name(['admin/products']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-grid-alt'></i>
                                <p>Danh sách sản phẩm</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/product-policies"
                                class="nav-link <?= check_route_name(['admin/product-policies']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-grid-alt'></i>
                                <p>Chính sách sản phẩm</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/articles"
                                class="nav-link <?= check_route_name(['admin/articles']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-news'></i>
                                <p>Tin tức</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/services"
                                class="nav-link <?= check_route_name(['admin/services']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-cog'></i>
                                <p>Dịch vụ</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/service-types"
                                class="nav-link <?= check_route_name(['admin/service-types']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-cog'></i>
                                <p>Loại dịch vụ</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/page-types"
                                class="nav-link <?= check_route_name(['admin/page-types']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-grid-alt'></i>
                                <p>Danh mục Footer</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/pages"
                                class="nav-link <?= check_route_name(['admin/pages']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-file'></i>
                                <p>Trang tin footer</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/photos"
                                class="nav-link <?= check_route_name(['admin/photos']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-image-alt'></i>
                                <p>Hình ảnh</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/sliders"
                                class="nav-link <?= check_route_name(['admin/sliders']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-image'></i>
                                <p>Slide hình</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/policies"
                                class="nav-link <?= check_route_name(['admin/policies']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-cog'></i>
                                <p>Chính sách - Giới thiệu</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/supports"
                                class="nav-link <?= check_route_name(['admin/supports']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-cog'></i>
                                <p>Hỗ trợ</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/settings"
                                class="nav-link <?= check_route_name(['admin/settings']) ? 'active' : '' ?>">
                                <i class='nav-icon bx bx-cog'></i>
                                <p>Cài đặt</p>
                            </a>
                        </li>
                    </ul>
                </li>





                <!-- Menu blog -->
                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file"></i>
                        <p>
                            Blogs
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('admin.blog-types.index')}}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Danh mục Blog</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('admin.blogs.index')}}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Blog</p>
                            </a>
                        </li>
                    </ul>
                </li> -->

                <!-- Menu tin tức -->


                <!-- <li class="nav-item menu-open">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Đơn hàng
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('admin.orders.index')}}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Đơn hàng mới</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('admin.orders.index')}}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Đơn hàng đã xong</p>
                            </a>
                        </li>
                    </ul>
                </li> -->

            </ul>
        </nav>
    </div>
</aside>