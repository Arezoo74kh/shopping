<?php
include_once __DIR__ . "/../models/basket-model.php";

//print_r($_SESSION);die;

    if(!isset($_SESSION['loggedUser']) ||  $_SESSION['loggedUser'] !== true) {
        header('Location: ../controllers/login-controllers.php');
        exit;
    }else{
        $cart = checkCart($_SESSION['userId']);
        if($cart == null){
            $user_id = $_SESSION['userId'];
            $create_cart = createCart($user_id);
            if($create_cart) {
            $get_cart_id = getElementById($user_id);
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
            $checkProduct = checkProduct ($product_id,$cart_id);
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

