<?php

include "../../tools/connection.php";

function getProducts()
{
    global $connect;
    $sql = "SELECT p.*,c.title AS cname FROM `products` AS p JOIN `categories` AS c ON p.category_id = c.category_id";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function getParentProducts()
{
    global $connect;
    $sql = " SELECT `title` , `category_id`  FROM `categories`";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}
function getProductById($id)
{
    global $connect;
    $sql = " SELECT * FROM `products` WHERE product_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addProduct($data = [])
{
    global $connect;
    $sql = "INSERT INTO `products` SET  `title`=? , `price`=? ,`status`=? ,`category_id`=? ,`image`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $data['title']);
    $stmt->bindValue(2, $data['price']);
    $stmt->bindValue(3, $data['status']);
    $stmt->bindValue(4, $data['category_id']);
    $stmt->bindValue(5, $data['image']);
    $stmt->execute();
    return true;
}
function deleteProduct($id){
    global $connect;
    $sql="DELETE FROM `db_store`.`products` WHERE `product_id` =?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$id);
    $result = $stmt->execute();
    return $result ? true : false;
}

function updateProduct($id , $data = []){
    global $connect;
    $sql = "UPDATE `products` SET `title`=? , `price`=? , `status`=? ,`category_id`=?";
    if($data['image'] != ''){
        $sql .=",image= '{$data['image']}'" ;
    }
    $sql .= " WHERE `product_id` =?";
    $result = $connect->prepare($sql);
    $result->bindValue(1, (string) $data['title']);
    $result->bindValue(2, (int) $data['price']);
    $result->bindValue(3, (int) $data['status']);
    $result->bindValue(4, (int) $data['parent_id']);
    $result->bindValue(5, (int) $id);
    if(!$result->execute()) return false;

    return true;
}

function getProductBySearch($key)
{
    global $connect;
    $sql =  "SELECT p.*,c.title AS cname FROM `products` AS p JOIN `categories` AS c ON p.category_id = c.category_id WHERE p.title LIKE ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, '%'.$key.'%');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDiscountProducts()
{
    global $connect;
    $sql =  "SELECT d.discount_percent AS discount , p.product_id AS product_id FROM `discounts` AS d LEFT JOIN `products` AS p ON d.product_id = p.product_id";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteDiscountByProduct($product_id)
{
    global $connect;
    $sql="DELETE FROM `db_store`.`discounts` WHERE `product_id` =?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$product_id);
    $result = $stmt->execute();
    return $result ? true : false;
}