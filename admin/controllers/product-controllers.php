<?php
include_once "../../utilities/helpers.php";
include_once "../models/product-model.php";



$action = $_GET['action'];

if ($action=='add') {
    $e = false;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!$_POST["title"] != "") {
            $e = "عنوان را وارد کنید";
            return include "../views/products/product-add.php";
        }
        $_POST['status'] = (!$_POST['status']) ? 0 : 1;
        $image = uploadImage('products');

        $e = validateImg($image);

        if ($e) {
            $rows = $_SESSION['category_id'];
            return include "../views/products/product-add.php";
        }

        $_POST['image'] = $image;

        addProduct($_POST);
        header("location:product-controllers.php?action=all");
        exit();
    }else{
        $rows = getParentProducts();
        return include "../views/products/product-add.php";
    }
}

if ($action == 'all') {
    $rows = getProducts();
    $discounts = getDiscountProducts();
    return include "../views/products/product-read.php";
}

if ($action=='edit') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if($_FILES['fileToUpload']['name'] != ''){

            $image = uploadImage('products');
            $e = false;
            $e = validateImg($image);

            if ($e) {
                $rows = $_SESSION['product_id'];
                return include "../views/products/product-update.php";
            }
            $_POST['image'] = $image;

            $product = getProductById($_GET['id']);
            $path = $product['image'];
            unlink( "../" . $path);
        }

        $product = updateProduct($_GET['id'] , $_POST);
        header("location:product-controllers.php?action=all");
        exit;
    }else{
        $product = getProductById($_GET['id']);
        $rows = getParentProducts();
        return include "../views/products/product-update.php";
    }
}

if ($action=='delete') {
    $product = getProductById($_GET['id']);
    $path = $product['image'];
    $result = deleteProduct($_GET['id']);
    if($result)
    {
        deleteDiscountByProduct($_GET['id']);
        unlink( "../" . $path);
        header("location:product-controllers.php?action=all");
        exit;
    }
    $e="حذف انجام نشد";
    include "../views/products/product-read.php";
}

if ($action == 'search') {
    $key = $_POST['key'];
    $searchResult = getProductBySearch($key);
    include "../views/products/product-search.php";
}


die('مسیر پیدا نشد...');





