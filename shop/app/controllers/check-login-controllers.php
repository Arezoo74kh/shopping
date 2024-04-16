<?php
include_once __DIR__ . "/../models/cart-model.php";

//session_start();
//print_r($_SESSION);die;

    if(!isset($_SESSION['loggedUser']) ||  $_SESSION['loggedUser'] !== true) {
        header('Location: ../controllers/login-controllers.php');
        exit;
    }else{
        $cart = checkCart($_SESSION['userId']);
        if($cart == null){
            $create_cart = creatCart($_SESSION['userId']);
            if($create_cart) {
            $get_cart_id = getElementById($_SESSION['userId']);
            $cart_id = $get_cart_id['cart_id'];
            $product_id = $_GET['product_id'];
            $quantity = 1;
            $cart_items = createCartItem($cart_id,$product_id,$quantity);
            header('Location: ../../../index.php');
            exit();
            }
        }else{
            $get_cart_id = getElementById($_SESSION['userId']);
            $cart_id = $get_cart_id['cart_id'];
            $product_id = $_GET['product_id'];
            $checkProduct = checkProduct ($product_id);
            if($checkProduct == null){
                $quantity = 1;
                $cart_items = createCartItem($cart_id,$product_id,$quantity);
                header('Location: ../../../index.php');
                exit();
            }else{
                $cart_items = updateCartItem($product_id);
                header('Location: ../../../index.php');
                exit();
            }
        }

}

