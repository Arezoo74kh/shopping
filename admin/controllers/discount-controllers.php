<?php
include_once "../../utilities/helpers.php";
include_once "../models/discount-model.php";



$action = $_GET['action'];

if ($action == 'all') {
    $discounts = getDiscounts();
    return include "../views/discount/discount.php";
}

if ($action=='add') {
    $e = false;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!$_POST["discount"] != "") {
            $e = "عنوان را وارد کنید";
            return include "../views/products/product-add.php";
        }else if($_POST["discount"] < 1 || $_POST["discount"] > 100){
            $e = "عددی بین 1 تا 100 وارد کنید";
            return include "../views/products/product-add.php";
            }
        $current_date = date('Y-m-d');
        $additional_days = $_POST['expired'];
        $new_date = date('Y-m-d', strtotime('+' . $additional_days . ' days', strtotime($current_date)));
        $_POST['expired'] = $new_date;

        addDiscount($_POST);
        header("location:discount-controllers.php?action=all");
        exit();
    }else{
        $rows = getTitleProducts();
        return include "../views/discount/discount-add.php";
    }
}

if ($action=='delete') {
    $result = deleteDiscount($_GET['id']);
    if($result)
    {
        header("location:discount-controllers.php?action=all");
        exit;
    }
    $e="حذف انجام نشد";
    include "../views/discount/discount.php";
}

if ($action=='edit') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $date_input = $_POST['expired'];
        $_POST['expired'] = date('Y-m-d', strtotime($date_input));
        $discount = updateDiscount($_GET['id'] , $_POST);
        if($discount){
            header("location:discount-controllers.php?action=all");
            exit;
        }
    }else{
        $discount = getDiscountById($_GET['id']);
        $product = getTitleProductsById($discount['product_id']);
        return include "../views/discount/discount-update.php";
    }
}