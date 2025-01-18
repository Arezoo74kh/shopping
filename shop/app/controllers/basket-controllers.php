<?php
include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/basket-model.php";


$action = $_GET['action'];

if ($action == 'basket') {
//    unset($_SESSION['total_price']);
//    unset($_SESSION['total_quantity']);
//    print_r($_SESSION);die;
    $get_cart_id = getElementById(intval($_SESSION['userId']));
    if ($get_cart_id != null) {
        $cart_id = $get_cart_id['cart_id'];
        $products = getProductsByCartId($cart_id);
        $discounts = getDiscountProduct();
        $factor = getSumPrice($cart_id);
    }
    include_once "../views/basket/basket.php";
}
if ($action == 'add') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//    print_r($_POST['itemId']);die();
        $e = [];
        if (!is_numeric($_POST['itemId'])) {
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check quantity this product
        //check item_id

        $add_quantity = addQuantity($_POST['itemId']);
        if (!$add_quantity) {
            echo "موجودی کافی نیست";
        }
        $get_cart_id = getElementById(intval($_SESSION['userId']));
        $cart_id = $get_cart_id['cart_id'];
        $item_id = $_POST['itemId'];
        $products = getProductByCartId($cart_id, $item_id);
        $factor = getSumPrice($cart_id);
        $formatted_price = number_format($products['total_price'], 0, '.', ',');
        $formatted_factor_price = number_format($factor['total_price'], 0, '.', ',');
        $item = ["total_price" => $formatted_price, "quantity" => $products['quantity']
            , "factor_total_price" => $formatted_factor_price, "factor_total_quantity" => $factor['total_quantity']];
        print_r(json_encode($item));
        die();
    }
}
if ($action == 'minus') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//    print_r($_POST['itemId']);die();
        $e = [];
        $item_id = $_POST['itemId'];
        if (!is_numeric($item_id)) {
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check quantity this product
        //check item_id
        $get_quantity = getQuantity($item_id);
        $quantity = $get_quantity['quantity'];
        if ($quantity <= 1) {
            $delete_item = deleteItem($_POST['itemId']);
            if (!$delete_item) {
                echo "حذف انجام نشد";
            }
            $quantity -= $quantity;
            $get_cart_id = getElementById(intval($_SESSION['userId']));
            $cart_id = $get_cart_id['cart_id'];
            $factor = getSumPrice($cart_id);
            $item = ["item_id" => $item_id, "quantity" => $quantity, "factor_total_price" => $factor['total_price'], "factor_total_quantity" => $factor['total_quantity']];
            print_r(json_encode($item));
            die();
        } else {
            $minus_quantity = minusQuantity($_POST['itemId']);
            if (!$minus_quantity) {
                echo "موجودی کافی نیست";
            }
            $get_cart_id = getElementById(intval($_SESSION['userId']));
            $cart_id = $get_cart_id['cart_id'];
            $item_id = $_POST['itemId'];
            $products = getProductByCartId($cart_id, $item_id);
            $factor = getSumPrice($cart_id);
            $formatted_price = number_format($products['total_price'], 0, '.', ',');
            $formatted_factor_price = number_format($factor['total_price'], 0, '.', ',');
            $item = ["total_price" => $formatted_price, "quantity" => $products['quantity']
                , "factor_total_price" => $formatted_factor_price, "factor_total_quantity" => $factor['total_quantity']];
            print_r(json_encode($item));
            die();
        }
    }
}

if ($action == 'delete') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//    print_r($_POST['itemId']);die();
        $e = [];
        $item_id = $_POST['itemId'];
        if (!is_numeric($item_id)) {
            $e['not_number'] = "خطایی رخ داده است.";
            print_r(json_encode($e));
            return;
        }
        //check item_id
        $delete_item = deleteItem($item_id);
        if (!$delete_item) {
            echo "حذف انجام نشد";
        }
        $get_cart_id = getElementById(intval($_SESSION['userId']));
        $cart_id = $get_cart_id['cart_id'];
        $factor = getSumPrice($cart_id);
        $item = ["item_id" => $item_id, "factor_total_price" => $factor['total_price'], "factor_total_quantity" => $factor['total_quantity']];
        print_r(json_encode($item));
    }
}
if ($action == 'submit-orders') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!isset($_POST['address'])) {
            $e = "آدرس را انتخاب کنید";
            $rows = getAddress($_SESSION['userId']);
            $result = [];
            if ($rows) {
                foreach ($rows as $row) {
                    $result[] = [
                        'address_id' => $row['address_id'],
                        'title_address' => $row['state'] . "-" . $row['city'] . "-" . $row['address_line1'] . "-" . $row['address_line2']
                    ];
                }
            }
            return include "../views/orders/submit-orders.php";
        }
        $userId = $_SESSION['userId'];
        $order_id = addOrders($userId, $_POST);
//        print_r($order_id);die;
        if ($order_id) {
            $basket = getBasketInformation($userId);
            if ($basket) {
                foreach ($basket as $row) {
                    $order_items[] = [
                        'product_id' => $row['product_id'],
                        'price' => $row['new_price'],
                        'quantity' => $row['quantity'],
                    ];
                }
            }
            $add_order_items = addOrdersItems($order_id, $order_items);
            if ($add_order_items) {
                $get_cart_id = getElementById(intval($_SESSION['userId']));
                $cart_id = $get_cart_id['cart_id'];
                deleteCartItems($cart_id);
                deleteCart($userId);
                header("location:basket-controllers.php?action=show-orders");
            }
        }

    } else {
        $rows = getAddress($_SESSION['userId']);
        $result = [];
        if ($rows) {
            foreach ($rows as $row) {
                $result[] = [
                    'address_id' => $row['address_id'],
                    'title_address' => $row['state'] . "-" . $row['city'] . "-" . $row['address_line1'] . "-" . $row['address_line2']
                ];
            }
        }
        return include "../views/orders/submit-orders.php";
    }
}


if ($action == 'submit-address') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $validation_address = validationAddress($_POST);

        if ($validation_address == "Validation is true") {
            $userId = $_SESSION['userId'];
            addAddress($userId, $_POST);
            header("location:basket-controllers.php?action=submit-orders");
            exit();
        } else {
            $e = $validation_address;
            return include "../views/orders/submit-address.php";
        }
    } else {

        return include "../views/orders/submit-address.php";
    }
}

if ($action == 'payment') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_GET['order_id'])) {
            $order_id = $_GET['order_id'];
            $payments = [
                'meli'=> 'بانک ملی',
                'tejarat' => 'بانک تجارت',
                'refah' => 'بانک رفاه',
                'saderat' => 'بانک صادرات',
                'payment_canceled' => 'پرداخت نشد',
            ];
            $_POST['payment_method'] = $payments[$_POST['payment']];
            confirm($order_id,$_POST);
        }
        $get_orders_id = getOrderIdByUserId(intval($_SESSION['userId']));
            if (isset($get_orders_id)) {
            foreach ($get_orders_id as $order) {
                deleteOrderItems($order['order_id']);
             }
            }
        deleteOrdersWithoutExpiredTime($_SESSION['userId']);
        header("location:basket-controllers.php?action=show-orders");

    } else {
        if (isset($_GET['order_id'])) {
            $order_id = $_GET['order_id'];
        }
        $payments = [
            'meli'=> 'بانک ملی',
            'tejarat' => 'بانک تجارت',
            'refah' => 'بانک رفاه',
            'saderat' => 'بانک صادرات',
            'payment_canceled' => 'پرداخت نشد',
        ];
        return include "../views/orders/payment.php";
    }
}

if ($action == 'show-orders') {
    $get_orders_id = getOrderIdByUserId($_SESSION['userId']);
    if ($get_orders_id != null) {
        $orders = [];
        foreach ($get_orders_id as $get_order_id) {
            $order_id = $get_order_id['order_id'];
            $products = getProductsByOrderId($order_id);
            $orders[] = $products;
        }
        return include "../views/orders/orders.php";
    } else {
        return include "../views/orders/orders.php";
    }
}