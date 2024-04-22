<?php

include_once __DIR__ . "/../models/home-model.php";


if(isset($_SESSION['userId'])){
    $user_id = $_SESSION['userId'];
    $basket = getCountProducts($user_id);
}


