<?php
include_once "../../utilities/helpers.php";
include_once "../models/order-model.php";



$action = $_GET['action'];

if ($action == 'all') {
    $orders = getAllOrders();
    return include "../views/orders/order-read.php";
}