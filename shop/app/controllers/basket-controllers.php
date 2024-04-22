<?php
include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/cart-model.php";

$action = $_GET['action'];

if($action == 'basket'){
    $get_cart_id = getElementById(intval($_SESSION['userId']));
    if($get_cart_id != null){
        $cart_id = $get_cart_id['cart_id'];
        $products = getProductsByCartId($cart_id);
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
        $item = ["total_price" => ($products['price'] * $products['quantity']) , "quantity" => $products['quantity']];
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
//            $delete_item = deleteItem($_POST['itemId']);
//            if(!$delete_item){
//                echo "حذف انجام نشد";
//            }
//            print_r(json_encode($item_id));
//            die();
        }else{
            $minus_quantity = minusQuantity($_POST['itemId']);
            if(!$minus_quantity){
                echo "موجودی کافی نیست";
            }
            $get_cart_id = getElementById(intval($_SESSION['userId']));
            $cart_id = $get_cart_id['cart_id'];
            $item_id = $_POST['itemId'];
            $products = getProductByCartId($cart_id , $item_id);
            $item = ["total_price" => ($products['price'] * $products['quantity']) , "quantity" => $products['quantity']];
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
        if(!is_numeric($_POST['itemId'])){
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check item_id

        $delete_item = deleteItem($_POST['itemId']);
        if(!$delete_item){
            echo "حذف انجام نشد";
        }
        print_r(json_encode($_POST['itemId']));
        die();
    }
}
