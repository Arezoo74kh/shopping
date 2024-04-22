<?php

include "../../tools/connection.php";

function getCategories()
{
    global $connect;
    $sql = "SELECT c.*,cp.title AS cname FROM `categories` AS c LEFT JOIN `categories` AS cp ON c.parent_id = cp.category_id";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function getParentCategories()
{
    global $connect;
    $sql = " SELECT `title` , `category_id`  FROM `categories` WHERE `parent_id` IS NULL ";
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

function addCategory($data = [])
{
    global $connect;
    $sql = "INSERT INTO `categories` SET  `title`=? ,`status`=? ,`parent_id`=? ,`image`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $data['title']);
    $stmt->bindValue(2, @$data['status']);
    $stmt->bindValue(3, @$data['parent_id']);
    $stmt->bindValue(4, $data['image']);
    $stmt->execute();
    return true;
}
 function deleteCategory($id){
     global $connect;
     $sql="DELETE FROM `db_store`.`categories` WHERE `category_id` =?";
     $stmt=$connect->prepare($sql);
     $stmt->bindvalue(1,$id);
     $result = $stmt->execute();
     return $result ? true : false;
 }

 function updateCategory($id , $data = []){
    global $connect;
     $sql = "UPDATE `categories` SET `title`=? ,`status`=? ,`parent_id`=?";
     if($data['image'] != ''){
         $sql .=",image= '{$data['image']}'" ;
     }
     $sql .= " WHERE `category_id` =?";
     $result = $connect->prepare($sql);
     $result->bindValue(1, (string) $data['title']);
     $result->bindValue(2, (int) $data['status']);
     if( $data['parent_id'] == null){
         $result->bindValue(3, NULL);
     }
     $result->bindValue(3, $data['parent_id']);
     $result->bindValue(4, (int) $id);
     if(!$result->execute()) return false;

     return true;
 }

function getCategoryBySearch($key)
{
    global $connect;
    $sql =  "SELECT c.*,cp.title AS cname FROM `categories` AS c LEFT JOIN `categories` AS cp ON c.parent_id = cp.category_id WHERE c.title LIKE ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, '%'.$key.'%');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

