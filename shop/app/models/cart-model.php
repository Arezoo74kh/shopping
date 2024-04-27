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
    $sql = "INSERT INTO `cart_items` SET  `cart_id`=? ,`product_id`=? ,`quantity`=?";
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
    $sql = "UPDATE `cart_items` SET `quantity` = quantity + 1 WHERE `product_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$id);
    return $stmt->execute();
}

function getElementById($id)
{
    global $connect;
    $sql = " SELECT * FROM `carts` WHERE `user_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkProduct($id,$cart_id)
{
    global $connect;
    $sql = " SELECT * FROM `cart_items` WHERE product_id =? AND `cart_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->bindValue(2, $cart_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProductsByCartId($cart_id)
{
    global $connect;
    $sql = "SELECT DISTINCT p.*, i.* FROM cart_items AS i LEFT JOIN products AS p ON i.product_id = p.product_id WHERE i.cart_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $cart_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductByCartId($cart_id , $item_id)
{
    global $connect;
    $sql = "SELECT
    DISTINCT p.*, i.* ,
    SUM(CASE WHEN d.product_id IS NULL THEN p.price * i.quantity ELSE p.price * (1 - d.discount_percent / 100) * i.quantity END) AS total_price 
FROM
    cart_items AS i
    LEFT JOIN products AS p ON i.product_id = p.product_id
    LEFT JOIN discounts AS d ON p.product_id = d.product_id
WHERE
    i.cart_id =? AND i.item_id =?
GROUP BY
    i.cart_id;";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $cart_id);
    $stmt->bindValue(2, $item_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function addQuantity($item_id)
{
    global $connect;
    $sql = "UPDATE `cart_items` SET `quantity` = quantity + 1 WHERE `item_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$item_id);
    return $stmt->execute() ? true : false;
}
function minusQuantity($item_id)
{
    global $connect;
    $sql = "UPDATE `cart_items` SET `quantity` = quantity - 1 WHERE `item_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$item_id);
    return $stmt->execute() ? true : false;
}

function deleteItem($item_id)
{
    global $connect;
    $sql = "DELETE FROM `cart_items` WHERE `item_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$item_id);
    return $stmt->execute() ? true : false;
}

function getQuantity($item_id)
{
    global $connect;
    $sql = " SELECT quantity FROM `cart_items` WHERE `item_id` = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $item_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getSumPrice($item_id)
{
    global $connect;
    $sql = "SELECT
        SUM(CASE WHEN d.product_id IS NULL THEN p.price * i.quantity ELSE p.price * (1 - d.discount_percent / 100) * i.quantity END) AS total_price,
        SUM(i.quantity) AS total_quantity
    FROM
        cart_items AS i
        LEFT JOIN products AS p ON i.product_id = p.product_id
        LEFT JOIN discounts AS d ON p.product_id = d.product_id
    WHERE
        i.cart_id =?
    GROUP BY
        i.cart_id;";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $item_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function getDiscountProduct()
{
    global $connect;
    $sql = " SELECT p.product_id , d.* , p.price , p.price - ( p.price * d.discount_percent / 100) AS discount FROM `discounts` AS d LEFT JOIN `products` AS p ON d.product_id = p.product_id";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}