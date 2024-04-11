<?php

include_once __DIR__ . "/../../../tools/connection.php";

function addUser($data = [])
{
    global $connect;
    $sql = "INSERT INTO `users` SET  `username`=? ,`password`=? ,`role`=? ";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $data['username']);
    $stmt->bindValue(2, @$data['password']);
    $stmt->bindValue(3, 2);
    $stmt->execute();
    return true;
}