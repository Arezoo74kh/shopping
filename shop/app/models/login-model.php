<?php
include_once __DIR__ . "/../../../tools/connection.php";


function login($data = []){
    global $connect;
    $sql = "SELECT * FROM `users`  WHERE `username`=? AND `password`=? ";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $data['username']);
    $stmt->bindValue(2, @$data['password']);;
    $stmt->execute();
    if($stmt->rowCount()==1) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}