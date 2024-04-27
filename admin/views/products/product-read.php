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
                        محصولات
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
                                    <th>عکس محصول</th>
                                    <th>دسته بندی</th>
                                    <th>قیمت محصول</th>
                                    <th>درصد تخفیف</th>
                                    <th>قیمت با تخفیف</th>
                                    <th>وضعیت نمایش</th>
                                    <th>تاریخ ثبت</th>
                                    <th>تاریخ به روز رسانی</th>
                                    <th>ویرایش/حذف</th>
                                </tr>
                                <?php
                                global $rows;
                                global $discounts;
                                $discounts_percent = [];
                                if (isset($discounts)) {
                                    foreach ($discounts as $discount) {
                                        $discounts_percent[$discount['product_id']] = $discount['discount'];
                                    }
                                }
                                if($rows): foreach($rows as $row) : ?>
                                        <tr class="text-center">
                                        <td><?= $row["product_id"] ?></td>
                                        <td><?= $row["title"] ?></td>
                                        <td><img style="width: 90px" src="../<?= $row["image"] ?>" alt=""></td>
                                        <td><?= $row["cname"]?></td>
                                        <td><?= $row["price"] ?></td>
                                    <?php
                                    if (isset($discounts_percent[$row['product_id']])): ?>
                                        <td><?= $discounts_percent[$row['product_id']] . '%'?></td>
                                    <?php else: ?>
                                        <td>0%</td>
                                    <?php
                                        endif;
                                    ?>
                                    <?php
                                    if (isset($discounts_percent[$row['product_id']])): ?>
                                        <td><?= $row["price"] - ($discounts_percent[$row['product_id']] * $row["price"] / 100) ?></td>
                                    <?php else: ?>
                                        <td><?= $row["price"] ?></td>
                                    <?php
                                    endif;
                                    ?>
                                        <td class=" <?=$row['status']==1? 'label label-success' : 'label label-danger' ?>"><span><?= $row['status']==1 ? 'فعال' : 'غیر فعال' ?></span></td>
                                        <td><?= $row["created_at"] ?></td>
                                        <td><?= $row["updated_at"] ?></td>

                                        <td>
                                            <a href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=edit&id=<?= $row['product_id'] ?>" class="btn btn-default
                                            btn-icons"><i class="fa fa-edit"></i></a>
                                            <a onClick="javascript: return confirm('آیا مطمئن هستید؟')" href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=delete&id=<?= $row['product_id'] ?>" class="btn btn-default btn-icons"><i class="fa fa-trash"></i></a>
                                        </td>

                                    <?php
                                    endforeach;
                                else:?>
                                    <td> محصولی تعریف نشده است.</td>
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
