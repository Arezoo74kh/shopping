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
                        تخفیفات
                        <a class="btn btn-primary float-left text-white py-2 px-4" href="<?= BASE_URL ?>admin/controllers/discount-controllers.php?action=add">افزودن تخفیف جدید</a>
                    </h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <?php
        if(isset($e) && $e!=""):
            ?>
            <div>
                <strong>خطا وجود دارد :</strong> <?=$e;?>
            </div>
        <?php
        endif;
        ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">لیست تخفیفات</h3>

                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 500px;">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="table table-striped table-valign-middle mb-0">
                            <table class="table table-hover mb-0">
                                <tbody>
                                <tr class="text-center">
                                    <th>آیدی تخفیف</th>
                                    <th>عنوان محصول</th>
                                    <th> درصد تخفیف</th>
                                    <th>انقضای تخفیف</th>
                                    <th>وضعیت نمایش</th>
                                    <th>ویرایش تخفیف</th>
                                </tr>
                                <?php
                                global $discounts;
                                if($discounts):
                                    foreach($discounts as $discount) :
                                        ?>
                                        <tr class="text-center">
                                        <td><?= $discount["discount_id"] ?></td>
                                        <td><?= $discount["product_title"] ?></td>
                                        <td><?= $discount["discount_percent"] ?>%</td>
                                        <td><?= $discount["expired_at"] ?></td>
                                        <td class=" <?=$discount['status']==1? 'label label-success' : 'label label-danger'?>"><span><?= $discount['status']==1 ? 'فعال' : 'غیر فعال' ?></span></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>admin/controllers/discount-controllers.php?action=edit&id=<?= $discount['discount_id'] ?>" class="btn btn-default
                                            btn-icons"><i class="fa fa-edit"></i></a>
                                            <a onClick="javascript: return confirm('آیا مطمئن هستید؟')" href="<?= BASE_URL ?>admin/controllers/discount-controllers.php?action=delete&id=<?= $discount['discount_id'] ?>" class="btn btn-default btn-icons"><i class="fa fa-trash"></i></a>
                                        </td>
                                    <?php
                                    endforeach;
                                else:?>
                                    <td> تخفیفی تعریف نشده است.</td>
                                    </tr>
                                <?php
//                                  unset($_SESSION["categories"]);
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
