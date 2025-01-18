<?php

include_once __DIR__ . "/../../../tools/connection.php";

function checkCart($id)
{
    global $connect;
    $sql = " SELECT * FROM `carts` WHERE user_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createCart($id)
{
    global $connect;
    $sql = "INSERT INTO `carts` SET  `user_id`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return true;
}

function createCartItem($cart_id,$product_id,$quantity)
{
    global $connect;
    $sql = "INSERT INTO `cart_items` SET  `cart_id`=? ,`product_id`=? ,`quantity`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1,  $cart_id);
    $stmt->bindValue(2,  $product_id);
    $stmt->bindValue(3,  $quantity);
    $stmt->execute();
    return true;
}

function updateCartItem($id)
{
    global $connect;
    $sql = "UPDATE `cart_items` SET `quantity` = quantity + 1 WHERE `product_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$id);
    return $stmt->execute();
}

function getElementById($id)
{
    global $connect;
    $sql = " SELECT * FROM `carts` WHERE `user_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkProduct($id,$cart_id)
{
    global $connect;
    $sql = " SELECT * FROM `cart_items` WHERE product_id =? AND `cart_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->bindValue(2, $cart_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProductsByCartId($cart_id)
{
    global $connect;
    $sql = "SELECT DISTINCT p.*, i.* FROM cart_items AS i LEFT JOIN products AS p ON i.product_id = p.product_id WHERE i.cart_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $cart_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductByCartId($cart_id , $item_id)
{
    global $connect;
    $sql = "SELECT
    DISTINCT p.*, i.* ,
    SUM(CASE WHEN d.product_id IS NULL THEN p.price * i.quantity ELSE p.price * (1 - d.discount_percent / 100) * i.quantity END) AS total_price 
FROM
    cart_items AS i
    LEFT JOIN products AS p ON i.product_id = p.product_id
    LEFT JOIN discounts AS d ON p.product_id = d.product_id
WHERE
    i.cart_id =? AND i.item_id =?
GROUP BY
    i.cart_id;";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $cart_id);
    $stmt->bindValue(2, $item_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function addQuantity($item_id)
{
    global $connect;
    $sql = "UPDATE `cart_items` SET `quantity` = quantity + 1 WHERE `item_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$item_id);
    return $stmt->execute() ? true : false;
}
function minusQuantity($item_id)
{
    global $connect;
    $sql = "UPDATE `cart_items` SET `quantity` = quantity - 1 WHERE `item_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$item_id);
    return $stmt->execute() ? true : false;
}

function deleteItem($item_id)
{
    global $connect;
    $sql = "DELETE FROM `cart_items` WHERE `item_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$item_id);
    return $stmt->execute() ? true : false;
}

function getQuantity($item_id)
{
    global $connect;
    $sql = " SELECT quantity FROM `cart_items` WHERE `item_id` = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $item_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getSumPrice($item_id)
{
    global $connect;
    $sql = "SELECT
        SUM(CASE WHEN d.product_id IS NULL THEN p.price * i.quantity ELSE p.price * (1 - d.discount_percent / 100) * i.quantity END) AS total_price,
        SUM(i.quantity) AS total_quantity
    FROM
        cart_items AS i
        LEFT JOIN products AS p ON i.product_id = p.product_id
        LEFT JOIN discounts AS d ON p.product_id = d.product_id
    WHERE
        i.cart_id =?
    GROUP BY
        i.cart_id;";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $item_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function getDiscountProduct()
{
    global $connect;
    $sql = " SELECT p.product_id , d.* , p.price , p.price - ( p.price * d.discount_percent / 100) AS discount FROM `discounts` AS d LEFT JOIN `products` AS p ON d.product_id = p.product_id";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addAddress($userId ,$data = [])
{
    global $connect;
    $sql = "INSERT INTO `addresses` SET  `user_id`=? , `state`=? ,`city`=? ,`address_line1`=? ,`address_line2`=? ,`postal_code`=? ,`number`=?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $userId);
    $stmt->bindValue(2, $data['state']);
    $stmt->bindValue(3, $data['city']);                                         
    $stmt->bindValue(4, $data['address_line1']);
    $stmt->bindValue(5, $data['address_line2']);
    $stmt->bindValue(6, $data['postal_code']);
    $stmt->bindValue(7, $data['number']);
    $stmt->execute();
    return true;
}

function getAddress($id)
{
    global $connect;
    $sql = " SELECT * FROM `addresses` WHERE `user_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addOrders($userId ,$data = [])
{
    global $connect;
    $sql = "INSERT INTO `orders` SET `address_id`=? , `user_id`=? ,`status`=0 ,`authority`=0 ";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $data['address']);
    $stmt->bindValue(2, $userId);
    $stmt->execute();
    $order_id = $connect->lastInsertId();
    return $order_id;
}

function getBasketInformation($id)
{
    global $connect;
    $sql = " SELECT
    p.*,
    i.*,
    IFNULL(d.discount_percent, 0) AS discount_percent,
    CASE WHEN d.discount_percent IS NULL THEN p.price ELSE p.price * (1 - d.discount_percent / 100) END AS new_price
FROM
    carts c
    JOIN cart_items i ON c.cart_id = i.cart_id
    JOIN products p ON i.product_id = p.product_id
    LEFT JOIN discounts d ON p.product_id = d.product_id
WHERE
    c.user_id =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addOrdersItems($order_id, $order_items)
{
    global $connect;
    $sql = "INSERT INTO `order_items` SET  `order_id`=? , `product_id`=? ,`price`=? ,`quantity`=? ";
    $stmt = $connect->prepare($sql);
    foreach ($order_items as $item) {
        $stmt->bindValue(1, $order_id);
        $stmt->bindValue(2, $item['product_id']);
        $stmt->bindValue(3, $item['price']);
        $stmt->bindValue(4, $item['quantity']);
        $stmt->execute();
    }
    return true;
}

function deleteCartItems($cart_id)
{
    global $connect;
    $sql = "DELETE FROM `cart_items` WHERE `cart_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1, $cart_id);
    return $stmt->execute() ? true : false;
}

function deleteCart($user_id)
{
    global $connect;
    $sql = "DELETE FROM `carts` WHERE `user_id` = ?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1, $user_id);
    return $stmt->execute() ? true : false;
}

function getOrderIdByUserId($id)
{
    global $connect;
    $sql = " SELECT `order_id` FROM `orders` WHERE `user_id` =?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductsByOrderId($id)
{
    global $connect;
    $sql = "SELECT
    DISTINCT p.title , p.image ,oi.order_id, oi.price , oi.quantity
FROM
    orders AS o
    LEFT JOIN order_items AS oi ON o.order_id = oi.order_id
    LEFT JOIN products AS p ON p.product_id = oi.product_id
    LEFT JOIN discounts AS d ON p.product_id = d.product_id
WHERE
    o.order_id =? AND o.authority = 0";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getExpiredTime()
{
 global $connect;
    $sql = " SELECT 
            CASE 
                WHEN DATE_ADD(created_at, INTERVAL 1 HOUR) < NOW() THEN 1
                ELSE 0
            END AS is_expired
        FROM orders";
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function deleteOrders($id)
{
    global $connect;
    $sql = "SELECT order_id FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 1";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $order_id = $result['order_id'];

    $sql = "DELETE FROM `orders` WHERE `user_id` = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $is_deleted = $stmt->execute() ? 1 : 0;

    return array(
        'is_deleted' => $is_deleted,
        'order_id' => $order_id
    );
}

function deleteOrdersWithoutExpiredTime($id){
    global $connect;
    $sql = "DELETE FROM `orders` WHERE `user_id` = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $id);
    $is_deleted = $stmt->execute() ? 1 : 0;
}

function deleteOrderItems($order_id)
{
    global $connect;
    $sql = "DELETE FROM `order_items` WHERE `order_id` = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(1, $order_id);
    return $stmt->execute() ? 1 : 0;
}

function confirm($order_id,$data=[])
{
    global $connect;
    $sql = "UPDATE `orders` SET `status` = 1 , `authority` = 1 , `payment_method` =? ,`payment_code` =? WHERE `order_id` =?";
    $stmt=$connect->prepare($sql);
    $stmt->bindvalue(1,$data['payment_method']);
    $stmt->bindvalue(2,$data['payment']);
    $stmt->bindvalue(3,$order_id);
    return $stmt->execute() ? true : false;
}