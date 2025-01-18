<?php

$products = getActiveProductsWithoutDiscount();
$discounts = getActiveProductsWithDiscount();

$check_discounts = checkDiscountProducts();
if (isset($check_discounts) && $check_discounts != null) {
    foreach ($check_discounts as $discount) {
        deleteExpiredDiscount($discount["discount_id"]);
    }
}

