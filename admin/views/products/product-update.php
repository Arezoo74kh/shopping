<?php
include_once __DIR__. "/../../header.php";
global $product;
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
                        دسته بندی ها / ویرایش
                        <a class="btn btn-primary float-left text-white py-2 px-4"
                        href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=all">بازگشت به صفحه محصولات</a>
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
            <div class="row mt-5">
                <div class="col-md-12">
                    <div class="card card-defualt">
                        <!-- form start -->
                        <form action="<?= BASE_URL?>admin/controllers/product-controllers.php?action=edit&id=<?=$product['product_id']?>"
                              method="post"
                              enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>عنوان</label>
                                            <input type="text" class="form-control" name="title" value="<?=$product['title'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>قیمت</label>
                                            <input type="text" class="form-control" name="price" value="<?=$product['price'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label> دسته بندی </label>
                                            <select class="form-control" name="parent_id">
                                                <?php
                                                global $rows;
                                                if($rows):
                                                    foreach ($rows as $row):
                                                        ?>
                                                        <option value="<?= $row['category_id']?>" <?= $row['category_id'] == $product['category_id'] ? 'selected' : ''?> ><?= $row['title'] ?></option>
                                                    <?php
                                                    endforeach;
                                                endif;
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>وضعیت نمایش</label>
                                            <select class="form-control" name="status">
                                                <option value="<?= $product['status']==1 ? 1 : 0 ?>" selected hidden><?= $product['status']==1 ? 'فعال' : 'غیر فعال' ?></option>
                                                <option value="1" >نمایش داده شود</option>
                                                <option value="0" >فعلا نمایش داده نشود</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>تصویر دسته بندی</label>
                                            <input class="form-control" type="file" name="fileToUpload">
                                            <img src="<?= BASE_URL.'admin/'. $product['image']; ?>" alt="image" width="75">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary float-left">به روز رسانی</button>
                            </div>
                        </form>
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
include_once __DIR__. "/../../footer.php";
?>
