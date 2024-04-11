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

function getActiveProducts()
{
    global $connect;
    $sql = " SELECT * FROM `products` WHERE `status` = 1 ";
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