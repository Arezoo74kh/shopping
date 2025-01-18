<?php

include_once __DIR__ . "/../../../tools/connection.php";

function getParentCategories()
{
    global $connect;
    $sql = " SELECT `title` , `category_id` , `image`  FROM `categories` WHERE `parent_id` IS NULL AND `status` = 1";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}
function getCategoryById($id)
{
    global $connect;
    $sql = " SELECT * FROM `categories` WHERE category_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getActiveProductsWithoutDiscount()
{
    global $connect;
    $sql = " SELECT * FROM `products` WHERE `status` = 1 AND product_id NOT IN ( SELECT product_id FROM discounts)";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getActiveProductsWithDiscount()
{
    global $connect;
    $sql = "SELECT p.*, d.* FROM `products` AS p JOIN `discounts` AS d ON p.product_id = d.product_id WHERE d.status = 1 AND p.product_id IN (SELECT product_id FROM discounts WHERE status = 1)";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductsByCategory($id)
{
    global $connect;
    $sql = " SELECT * FROM `products` WHERE category_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductBySearch($key)
{
    global $connect;
    $sql =  "SELECT * FROM `products` WHERE title LIKE ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, '%'.$key.'%');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCountProducts($id)
{
    global $connect;
    $sql = "SELECT c.user_id AS u, SUM(i.quantity) AS countProduct FROM cart_items AS i LEFT JOIN carts AS c ON i.cart_id = c.cart_id WHERE c.user_id =? GROUP BY c.cart_id;";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkDiscountProducts()
{
    global $connect;
    $sql = "SELECT discount_id FROM discounts WHERE expired_at <= CURRENT_DATE ;";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteExpiredDiscount($discount_id)
{
    global $connect;
    $sql = "DELETE FROM `discounts` WHERE `discount_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$discount_id);
    $stmt->execute();
}


