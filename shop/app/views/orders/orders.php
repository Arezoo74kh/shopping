<?php
include_once __DIR__ . "/../../../../utilities/helpers.php";
include_once __DIR__. "/../../../../header.php";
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
                        سبد خرید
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
                            <h3 class="card-title">لیست سفارشات</h3>

                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 500px;">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="table table-striped table-valign-middle mb-0"><table class="table table-hover mb-0">
                                <tbody>
                                <tr class="text-center">
                                    <th>عکس محصول</th>
                                    <th>نام محصول</th>
                                    <th>قیمت با تخفیف</th>
                                    <th>تعداد محصول</th>
                                    <th>قیمت کل</th>
                                </tr>
                                <?php
                                global $orders;
                                if (isset($orders)) {
                                    foreach ($orders as $order_index => $order) {
                                        $totalOrder = 0;
                                        foreach ($order as $product) {
                                            $hasProducts = true;
                                            ?>
                                            <tr class="text-center">
                                                <td><img style="width: 90px" src="<?= BASE_URL ?>admin/<?= $product["image"] ?>" alt=""></td>
                                                <td><?= $product["title"] ?></td>
                                                <td><?= number_format($product["price"]) ?></td>
                                                <td><?= $product["quantity"] ?></td>
                                                <td><?= number_format($product["quantity"] * $product["price"]) ?></td>
                                            </tr>
                                            <?php
                                            $order_id = $product['order_id'];
                                            $totalOrder += $product["quantity"] * $product["price"];
                                        }
                                        if (isset($hasProducts)) {
                                        ?>
                                        <tr class="text-center">
                                            <td colspan="4">جمع کل سفارش <?= $order_index + 1 ?></td>
                                            <td><?= number_format($totalOrder) ?></td>
                                        </tr>
                                        <tr class="text-center">
                                            <td colspan="5">
                                                <a href="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=payment&order_id=<?= $order_id ?>" class="btn
                                                btn-primary">پرداخت</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } }else {
                                    ?>
                                    <tr>
                                        <td colspan="5">سفارشی برای شما ثبت نشده است.</td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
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
include_once __DIR__. "/../../../../footer.php";
?>



