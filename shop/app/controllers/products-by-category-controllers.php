<?php

include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/home-model.php";

$action = $_GET['action'];

if($action == 'products') {
    $categoryId = $_GET['category_id'];
    $productsSelectedByCategory = getProductsByCategory($categoryId);
    return include "../views/category/select-by-category.php";
}