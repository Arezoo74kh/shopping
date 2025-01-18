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

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-9" style="margin: auto">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">فاکتور خرید شما (قیمت ها به تومان می باشد)</h3>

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
                                    <th>تعداد محصولات</th>
                                    <th>جمع کل</th>
                                    <th>ثبت سفارش</th>
                                </tr>
                                <?php
                                global $factor;
                                if($factor):
                                    ?>
                                    <tr class="text-center factor">
                                    <td class="total_quantity"><?= $factor["total_quantity"] ?></td>
                                    <td class="total_allPrice"><?=  $formattedPrice = number_format($factor["total_price"], 0, '', ''); ?> </td>
                                    <td class="label label-info">
                                        <a href="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=submit-orders"><i class="fa fa-credit-card"></i></a>
                                    </td>
                                <?php
                                    $_SESSION['total_price'] =  $formattedPrice = number_format($factor["total_price"], 0, '', '');
                                    $_SESSION['total_quantity'] = $factor["total_quantity"];
                                else:?>
                                    <td> محصولی در فاکتور شما وجود ندارد.</td>
                                    </tr>
                                <?php
                                endif;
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

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">لیست محصولات موجود در سبد خرید</h3>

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
                                    <th>عکس محصول</th>
                                    <th>نام محصول</th>
                                    <th>قیمت واحد</th>
                                    <th>قیمت با تخفیف</th>
                                    <th>قیمت کل</th>
                                    <th>تعداد محصول</th>
                                    <th>اضافه</th>
                                    <th>کم</th>
                                    <th>حذف</th>
                                </tr>
                                <?php
                                global $discounts;
//                                var_dump($discounts);die();
                                $new_price = [];
                                if (isset($discounts)) {
                                    foreach ($discounts as $discount) {
                                        $new_price[$discount['product_id']] = $discount['discount'];
                                    }
                                }
                                global $products;
                                if($products):
                                    foreach($products as $product) :
                                ?>
                                <tr class="text-center product-<?=$product['item_id']?>">
                                    <td><img style="width: 90px" src="<?= BASE_URL ?>admin/<?= $product["image"] ?>" alt=""></td>
                                    <td><?= $product["title"] ?></td>
                                    <td><?= $product["price"] ?></td>
                                    <?php
                                    if (isset($new_price[$product['product_id']])):?>
                                        <td><?= $formattedPrice = number_format($new_price[$product['product_id']], 0, '', ''); ?> </td>
                                    <?php else:?>
                                        <td><?= $product["price"] ?></td>
                                    <?php
                                    endif;
                                    if (isset($new_price[$product['product_id']])):?>
                                        <td class="price-<?=$product['item_id']?>"><?= $new_price[$product['product_id']] * $product["quantity"] ?></td>
                                    <?php else:?>
                                        <td class="price-<?=$product['item_id']?>"><?= $product["price"] * $product["quantity"] ?></td>
                                    <?php
                                    endif;
                                    ?>
                                    <td class="quantity-<?=$product['item_id']?>"><?= $product["quantity"] ?></td>
                                    <td class="label label-success">
<!--                                        <a href="shop/app/controllers/basket-controllers.php?action=plus-product&itemId="><i class="fa fa-plus" style="padding-right: 10px"></i></a>-->
                                        <button class="fa fa-plus addProductBtn" data-itemId="<?=$product["item_id"]?> "></button>
                                    </td>
                                    <td class="label label-danger">
                                        <button class="fa fa-minus minusProductBtn" data-itemId="<?=$product["item_id"]?>"></button>
                                    </td>
                                    <td class="label label-warning">
                                        <button class="fa fa-trash deleteProductBtn" data-itemId="<?=$product["item_id"]?>"></button>
                                    </td>
                                <?php
                                endforeach;
                                else:?>
                                    <td> محصولی در سبد شما وجود ندارد.</td>
                                    </tr>
                                <?php
                                endif;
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

<script>
    $(document).ready(function() {
        $('.addProductBtn').click(function() {
            const itemId = $(this).attr('data-itemId');
            $.ajax({
                type: 'post',
                url: 'http://localhost/shopping/shop/app/controllers/basket-controllers.php?action=add',
                data: { itemId: itemId },
                success: function(response) {
                    console.log(response);
                    $(`.product-${itemId} .price-${itemId}`).html(response.total_price);
                    $(`.product-${itemId} .quantity-${itemId}`).html(response.quantity);
                    $(`.total_quantity`).html(response.factor_total_quantity);
                    $(`.total_allPrice`).html(response.factor_total_price);
                },
                error: function(error) {
                    console.log(error);
                    // alert('خطا در افزودن محصول');
                }
            });
        });
        $('.minusProductBtn').click(function() {
            const itemId = $(this).attr('data-itemId');
            // alert(itemId);
            $.ajax({
                type: 'post',
                url: 'http://localhost/shopping/shop/app/controllers/basket-controllers.php?action=minus',
                data:{ itemId: itemId },
                success: function(response) {
                    console.log(response);
                    if(response.quantity === 0){
                        $(`.product-${itemId}`).remove();
                        $(`.total_quantity`).html(response.factor_total_quantity);
                        $(`.total_allPrice`).html(response.factor_total_price);
                    }else{
                        $(`.product-${itemId} .price-${itemId}`).html(response.total_price);
                        $(`.product-${itemId} .quantity-${itemId}`).html(response.quantity);
                        $(`.total_quantity`).html(response.factor_total_quantity);
                        $(`.total_allPrice`).html(response.factor_total_price);
                    }
                },
                error: function(error) {
                    console.log(error);
                    // alert('خطا در افزودن محصول');
                }
            });
        });
        $('.deleteProductBtn').click(function() {
            const itemId = $(this).attr('data-itemId');
            // alert(itemId);
            $.ajax({
                type: 'post',
                url: 'http://localhost/shopping/shop/app/controllers/basket-controllers.php?action=delete',
                data: { itemId: itemId },
                success: function(response) {
                    $(`.product-${itemId}`).remove();
                    $(`.total_quantity`).html(response.factor_total_quantity);
                    $(`.total_allPrice`).html(response.factor_total_price);
                },
                error: function(error) {
                    alert(error);
                }
            });
        });
    });
</script>


