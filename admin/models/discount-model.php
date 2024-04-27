<?php

include "../../tools/connection.php";

function getDiscounts()
{
    global $connect;
    $sql = "SELECT d.*,p.title AS product_title FROM `discounts` AS d LEFT JOIN `products` AS p ON d.product_id = p.product_id";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function getTitleProducts()
{
    global $connect;
    $sql = "SELECT p.product_id, p.title FROM products AS p WHERE p.product_id NOT IN ( SELECT product_id FROM discounts);";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function addDiscount($data = [])
{
    global $connect;
    $sql = "INSERT INTO `discounts` SET `product_id`=? , `discount_percent`=? ,`status`=? , `expired_at`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $data['product_id']);
    $stmt->bindValue(2, $data['discount']);
    $stmt->bindValue(3, $data['status']);
    $stmt->bindValue(4, $data['expired']);
    $stmt->execute();

    return true;
}

function deleteDiscount($id)
{
    global $connect;
    $sql="DELETE FROM `db_store`.`discounts` WHERE `discount_id` =?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$id);
    $result = $stmt->execute();
    return $result ? true : false;
}

function getDiscountById($id)
{
    global $connect;
    $sql = " SELECT * FROM `discounts` WHERE discount_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateDiscount($id , $data = [])
{
    global $connect;
    $sql = "UPDATE `discounts` SET  `discount_percent`=? , `status`=? ,`expired_at`=? WHERE `discount_id`=?";
    $result = $connect->prepare($sql);
    $result->bindValue(1, (int) $data['discount']);
    $result->bindValue(2, (int) $data['status']);
    $result->bindValue(3, $data['expired']);
    $result->bindValue(4, (int) $id);
    if(!$result->execute()) return false;
    return true;
}

function getTitleProductsById($id)
{
    global $connect;
    $sql = " SELECT title FROM `products` WHERE product_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}