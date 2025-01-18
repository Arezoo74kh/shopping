<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ثبت آدرس</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>shop/public/css/style.css">
</head>
<body class="background">
<div class="container-form" style="margin-top: -120px">
    <form action="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=submit-address" method="post">
        <div class="form-contents">
            <a href="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=submit-orders"><i
                        class="fa-solid fa-house">برگشت</i></a>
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
            <div class="form-title">استان</div>
            <input type="text" name="state">
            <div class="form-title">شهر</div>
            <input type="text" name="city">
            <div class="form-title">آدرس بخش اول</div>
            <input type="text" name="address_line1">
            <div class="form-title">آدرس بخش دوم</div>
            <input type="text" name="address_line2">
            <div class="form-title">کد پستی</div>
            <input type="text" name="postal_code">
            <div class="form-title">شماره تماس</div>
            <input type="text" name="number">
            <button>ثبت نهایی</button>
        </div>
    </form>
</div>
</body>
</html>
