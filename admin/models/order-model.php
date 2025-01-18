<?php

include "../../tools/connection.php";


function getAllOrders()
{
    global $connect;
    $sql = "SELECT
    u.username,
    o.*,
    SUM(oi.price) AS total_price ,
    SUM(oi.quantity) AS total_quantity
FROM
    orders AS o
    LEFT JOIN users AS u ON o.user_id = u.id
    LEFT JOIN order_items AS oi ON o.order_id = oi.order_id
    LEFT JOIN addresses AS a ON o.address_id = a.address_id
GROUP BY
    o.order_id 
ORDER BY 
    o.order_id desc";
    $sql = $connect->query($sql);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}