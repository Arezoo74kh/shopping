<?php
include_once __DIR__. "/../../header.php";
//session_start();
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 mt-4">
                <div class="col-12">
                    <h1 class="m-0 text-dark">
                        <a class="nav-link drawer" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
                        دسته بندی ها
                        <a class="btn btn-primary float-left text-white py-2 px-4"
                           href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=add">افزودن محصول جدید</a>
                    </h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">لیست محصولات</h3>

                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 500px;">
                                    <form action="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=search" method="post" style="display: flex; width: 500px">
                                        <input type="text" name="key" class="form-control float-right" placeholder="جستجو">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="table table-striped table-valign-middle mb-0">
                            <table class="table table-hover mb-0">
                                <tbody>
                                <tr class="text-center">
                                    <th>آیدی محصول</th>
                                    <th>عنوان محصول</th>
                                    <th>قیمت محصول</th>
                                    <th>عکس محصول</th>
                                    <th>دسته بندی</th>
                                    <th>وضعیت نمایش</th>
                                    <th>تاریخ ثبت</th>
                                    <th>تاریخ به روز رسانی</th>
                                    <th>ویرایش/حذف</th>
                                </tr>
                                <?php
                                global $searchResult;
                                if($searchResult):
                                    foreach($searchResult as $result) :
                                        ?>
                                        <tr class="text-center">
                                        <td><?= $result["product_id"] ?></td>
                                        <td><?= $result["title"] ?></td>
                                        <td><?= $result["price"] ?></td>
                                        <td><img style="width: 90px" src="../<?= $result["image"] ?>" alt=""></td>
                                        <td><?= $result["cname"]?></td>
                                        <td class=" <?=$result['status']==1? 'label label-success' : 'label label-danger'?>"><span><?= $result['status']==1 ? 'فعال' : 'غیر فعال' ?></span></td>
                                        <td><?= $result["created_at"] ?></td>
                                        <td><?= $result["updated_at"] ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=edit&id=<?= $result['product_id'] ?>" class="btn btn-default btn-icons"><i class="fa fa-edit"></i></a>
                                            <a onClick="javascript: return confirm('آیا مطمئن هستید؟')" href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=delete&id=<?=$result['category_id'] ?>" class="btn btn-default btn-icons"><i class="fa fa-trash"></i></a>
                                        </td>
                                    <?php
                                    endforeach;
                                else:?>
                                    <td> محصولی با این نام تعریف نشده است.</td>
                                    </tr>
                                <?php
                                endif;
                                ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                    <!--                    <div class="d-flex justify-content-center">-->
                    <!--                        <ul class="pagination mt-3">-->
                    <!--                            <li class="page-item"><a class="page-link" href="#">«</a></li>-->
                    <!--                            <li class="page-item"><a class="page-link" href="#">۱</a></li>-->
                    <!--                            <li class="page-item"><a class="page-link" href="#">۲</a></li>-->
                    <!--                            <li class="page-item"><a class="page-link" href="#">۳</a></li>-->
                    <!--                            <li class="page-item"><a class="page-link" href="#">»</a></li>-->
                    <!--                        </ul>-->
                    <!--                    </div>-->
                </div>
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php
include_once __DIR__. "/../../footer.php";
?>
