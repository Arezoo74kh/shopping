<?php

include_once __DIR__ . "/../../../tools/connection.php";

function checkCart($id)
{
    global $connect;
    $sql = " SELECT * FROM `carts` WHERE user_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function creatCart($id)
{
    global $connect;
    $sql = "INSERT INTO `carts` SET  `user_id`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return true;
}

function createCartItem($cart_id,$product_id,$quantity)
{
    global $connect;
    $sql = "INSERT INTO `cart_items` SET  `cart_id`=? ,`product_id`=? ,`quantity`=? ";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1,  $cart_id);
    $stmt->bindValue(2,  $product_id);
    $stmt->bindValue(3,  $quantity);
    $stmt->execute();
    return true;
}

function updateCartItem($id)
{
    global $connect;
    $sql = "UPDATE `cart_items` SET `quantity` = quantity + 1 WHERE `product_id` = ? ";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$id);
    return $stmt->execute();
}

function getElementById($id)
{
    global $connect;
    $sql = " SELECT cart_id FROM `carts` WHERE `user_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkProduct($id)
{
    global $connect;
    $sql = " SELECT * FROM `cart_items` WHERE product_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
