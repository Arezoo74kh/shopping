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
                                    <th>قیمت کل</th>
                                    <th>تعداد محصول</th>
                                    <th>اضافه</th>
                                    <th>کم</th>
                                    <th>حذف</th>
                                </tr>
                                <?php
                                global $products;
                                if($products):
                                foreach($products as $product) :
                                ?>
                                <tr class="text-center product-<?=$product['item_id']?>">
                                    <td><img style="width: 90px" src="<?= BASE_URL ?>admin/<?= $product["image"] ?>" alt=""></td>
                                    <td><?= $product["title"] ?></td>
                                    <td><?= $product["price"] ?></td>
                                    <td class="price-<?=$product['item_id']?>"><?= $product["price"] ?></td>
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
                    $(`.product-${itemId} .price-${itemId}`).html(response.total_price);
                    $(`.product-${itemId} .quantity-${itemId}`).html(response.quantity);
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
                },
                error: function(error) {
                    alert(error);
                }
            });
        });
    });
</script>


