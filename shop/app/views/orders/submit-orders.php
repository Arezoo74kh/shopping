<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ثبت سفارش</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>shop/public/css/style.css">
</head>
<body class="background">
<div class="container-form" >
    <form action="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=submit-orders" method="post">
        <div class="form-contents">
            <a href="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=basket"><i class="fa-solid fa-house">برگشت</i></a>
            <div class="form-logo">
                <img src="<?= BASE_URL ?>shop/public/images/logo.webp" alt="">
            </div>
            <div class="form-title" style="background-color: #D71921; color: white; border-radius: 20%">
                <?php
                if(isset($e) && $e!=""):
                    ?>
                    <?=$e;?>
                <?php
                endif;
                ?>
            </div>
            <div class="form-title">مجموع اقلام</div>
            <input type="text" value="<?= $_SESSION['total_quantity'] ?>" readonly
                   style="text-align: center">
            <div class="form-title">مبلغ کل</div>
            <input type="text" value="<?= $_SESSION['total_price'] ?> تومان " readonly
                   style="text-align: center">
            <div class="form-title">آدرس</div>
            <select class="form-control" name="address" style="width: 100%">
                <?php
                global $result;
                if($result):
                    foreach ($result as $address):
                        ?>
                        <option value="0" disabled selected hidden>آدرس را انتخاب کنید...</option>
                        <option value="<?= $address['address_id']?>"><?= $address['title_address'] ?></option>
                    <?php
                    endforeach;
                endif;
                ?>
            </select>
            <div class="form-title">تا یک ساعت آینده در پنل شما این سفارش قابل پرداخت می باشد.</div>
            <div class="form-title"><a href="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=submit-address">ثبت آدرس جدید</a></div>
            <button name="payment">ثبت نهایی</button>
        </div>
    </form>
</div>
</body>
</html>
