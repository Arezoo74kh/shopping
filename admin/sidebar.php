
<aside class="main-sidebar sidebar-dark-primary">

    <!-- Sidebar -->
    <div class="sidebar">
        <div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item has-treeview" style="text-align: center">
                        <a href="<?= BASE_URL ?>shop/app/controllers/logout-controllers.php" class="nav-link active">
                            <p>
                                صفحه اصلی
                            </p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fa fa-image"></i>
                            <p>
                                مدیریت محصولات
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=add"
                                   class="nav-link">
                                    <i class="fa fa-plus nav-icon"></i>
                                    <p>افزودن محصول</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=all"
                                   class="nav-link">
                                    <i class="fa fa-list nav-icon"></i>
                                    <p>لیست محصولات</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fa fa-image"></i>
                            <p>
                                مدیریت دسته بندی
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/category-controllers.php?action=add"
                                   class="nav-link">
                                    <i class="fa fa-plus nav-icon"></i>
                                    <p>افزودن دسته بندی</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/category-controllers.php?action=all" class="nav-link">
                                    <i class="fa fa-list nav-icon"></i>
                                    <p>لیست دسته بندی ها</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fa fa-image"></i>
                            <p>
                                مدیریت تخفیفات
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/discount-controllers.php?action=add"
                                   class="nav-link">
                                    <i class="fa fa-plus nav-icon"></i>
                                    <p>اعمال تخفیف جدید</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/discount-controllers.php?action=all"
                                   class="nav-link">
                                    <i class="fa fa-list nav-icon"></i>
                                    <p>لیست تخفیفات</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fa fa-image"></i>
                            <p>
                                مدیریت سفارشات
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>admin/controllers/order-controllers.php?action=all"
                                   class="nav-link">
                                    <i class="fa fa-list nav-icon"></i>
                                    <p>لیست سفارشات</p>
                                </a>
                            </li>
                        </ul>
                    </li>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
    </div>
    <!-- /.sidebar -->
</aside>