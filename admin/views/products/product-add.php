<?php
include_once __DIR__. "/../../header.php";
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
                        محصولات / افزودن
                        <a class="btn btn-primary float-left text-white py-2 px-4" href="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=all">بازگشت
                            به صفحه محصولات</a>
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
                        <form action="<?= BASE_URL ?>admin/controllers/product-controllers.php?action=add" method="post" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>عنوان</label>
                                            <input type="text" class="form-control" name="title" placeholder="عنوان را وارد کنید">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>قیمت</label>
                                            <input type="text" class="form-control" name="price" placeholder="قیمت راوارد کنید">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label> دسته بندی </label>
                                            <select class="form-control" name="category_id">
                                                <?php
                                                global $rows;
                                                if($rows):
                                                    foreach ($rows as $row):
                                                        ?>
                                                        <option value="0" disabled selected hidden> دسته بندی را انتخاب کنید...</option>
                                                        <option value="<?= $row['category_id']?>"><?= $row['title'] ?></option>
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
                                                <option value="1" selected hidden> نمایش داده شود</option>
                                                <!--                                                  <option value="1" selected>نمایش داده شود</option>-->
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
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary float-left" value="send" name="save">ذخیره کردن</button>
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
include_once __DIR__. "/../../footer.php"
?>
