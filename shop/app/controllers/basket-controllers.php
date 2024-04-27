<?php
include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/cart-model.php";

$action = $_GET['action'];

if($action == 'basket'){
    $get_cart_id = getElementById(intval($_SESSION['userId']));
    if($get_cart_id != null){
        $cart_id = $get_cart_id['cart_id'];
        $products = getProductsByCartId($cart_id);
        $discounts = getDiscountProduct();
        $factor = getSumPrice($cart_id);
    }
    include_once "../views/basket/basket.php";
}
if($action == 'add'){
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//    print_r($_POST['itemId']);die();
        $e = [];
        if(!is_numeric($_POST['itemId'])){
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check quantity this product
        //check item_id

        $add_quantity = addQuantity($_POST['itemId']);
        if(!$add_quantity){
            echo "موجودی کافی نیست";
        }
        $get_cart_id = getElementById(intval($_SESSION['userId']));
        $cart_id = $get_cart_id['cart_id'];
        $item_id = $_POST['itemId'];
        $products = getProductByCartId($cart_id , $item_id);
        $factor = getSumPrice($cart_id);
        $formatted_price = number_format($products['total_price'], 0, '.', ',');
        $formatted_factor_price = number_format($factor['total_price'], 0, '.', ',');
        $item = ["total_price" => $formatted_price , "quantity" => $products['quantity']
            , "factor_total_price" => $formatted_factor_price , "factor_total_quantity" => $factor['total_quantity']];
        print_r(json_encode($item));
        die();
    }
}
if($action == 'minus'){
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//    print_r($_POST['itemId']);die();
        $e = [];
        $item_id = $_POST['itemId'];
        if(!is_numeric($item_id)){
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check quantity this product
        //check item_id
        $get_quantity = getQuantity($item_id);
        $quantity = $get_quantity['quantity'];
        if($quantity <= 1){
            $delete_item = deleteItem($_POST['itemId']);
            if(!$delete_item){
                echo "حذف انجام نشد";
            }
            $quantity -= $quantity;
            $get_cart_id = getElementById(intval($_SESSION['userId']));
            $cart_id = $get_cart_id['cart_id'];
            $factor = getSumPrice($cart_id);
            $item = ["item_id" => $item_id , "quantity" => $quantity , "factor_total_price" => $factor['total_price'] , "factor_total_quantity" => $factor['total_quantity']];
            print_r(json_encode($item));
            die();
        }else{
            $minus_quantity = minusQuantity($_POST['itemId']);
            if(!$minus_quantity){
                echo "موجودی کافی نیست";
            }
            $get_cart_id = getElementById(intval($_SESSION['userId']));
            $cart_id = $get_cart_id['cart_id'];
            $item_id = $_POST['itemId'];
            $products = getProductByCartId($cart_id , $item_id);
            $factor = getSumPrice($cart_id);
            $formatted_price = number_format($products['total_price'], 0, '.', ',');
            $formatted_factor_price = number_format($factor['total_price'], 0, '.', ',');
            $item = ["total_price" => $formatted_price , "quantity" => $products['quantity']
                , "factor_total_price" => $formatted_factor_price , "factor_total_quantity" => $factor['total_quantity']];
            print_r(json_encode($item));
            die();
        }
    }
}

if($action == 'delete'){
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//    print_r($_POST['itemId']);die();
        $e = [];
        $item_id = $_POST['itemId'];
        if(!is_numeric($item_id)){
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check item_id
        $delete_item = deleteItem($item_id);
        if(!$delete_item){
            echo "حذف انجام نشد";
        }
        $get_cart_id = getElementById(intval($_SESSION['userId']));
        $cart_id = $get_cart_id['cart_id'];
        $factor = getSumPrice($cart_id);
        $item = ["item_id" => $item_id , "factor_total_price" => $factor['total_price'] , "factor_total_quantity" => $factor['total_quantity']];
        print_r(json_encode($item));
    }
}
