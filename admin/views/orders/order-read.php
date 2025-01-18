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
                            <h3 class="card-title">لیست سفارشات</h3>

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
                                    <th>شناسه سفارش</th>
                                    <th>نام مشتری</th>
                                    <th>وضعیت</th>
                                    <th>وضعیت پرداخت</th>
                                    <th>مبلغ کل</th>
                                    <th>تعداد کل</th>
                                    <th>تاریخ ثبت</th>
                                    <th>حذف/ویرایش</th>
                                </tr>
                                <?php
                                global $orders;
                                if($orders):
                                foreach($orders as $order) :
                                ?>
                                    <tr class="text-center">
                                    <td><?= $order["order_id"] ?></td>
                                    <td><?= $order["username"] ?></td>
                                    <td class="<?php
                                            if ($order['status'] == 0) {
                                                echo 'label label-default';
                                            } elseif ($order['status'] == 1) {
                                                echo 'label label-warning';
                                            } elseif ($order['status'] == 2) {
                                                echo 'label label-success';
                                            }
                                        ?>">
                                            <span><?php
                                            if ($order['status'] == 0) {
                                                echo 'تایید مشتری';
                                            } elseif ($order['status'] == 1) {
                                                echo 'در حال بررسی';
                                            } elseif ($order['status'] == 2){
                                                echo ' در حال ارسال';
                                            }
                                            ?></span>
                                        </td>
                                        <td class=" <?=$order['authority']==0? 'label label-danger' : 'label 
                                        label-success'?>"><span><?= $order['status']==0 ? 'ناموفق' : 'موفق'?></span></td>
                                    <td><?= $order["total_price"] ?></td>
                                    <td><?= $order["total_quantity"] ?></td>
                                    <td><?= $order["created_at"] ?></td>

                                        <td>
                                            <a href="<?= BASE_URL ?>admin/controllers/order-controllers.php?action=edit&id=<?= $order['order_id'] ?>" class="btn btn-default
                                            btn-icons"><i class="fa fa-edit"></i></a>
                                            <a onClick="javascript: return confirm('آیا مطمئن هستید؟')" href="<?= BASE_URL ?>admin/controllers/order-controllers.php?action=delete&id=<?= $order['order_id'] ?>" class="btn btn-default
                                            btn-icons"><i class="fa fa-trash"></i></a>
                                        </td>
                                    <?php
                                    endforeach;
                                else:?>
                                    <td> سفارشی وجود ندارد.</td>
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
