<?php
include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/home-model.php";

$action = $_GET['action'];

if ($action == 'search') {
    $key = $_POST['key'];
    $searchResult = getProductBySearch($key);
    include "../views/products/product-search.php";
}