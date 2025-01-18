
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>درگاه پرداخت</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>shop/public/css/style.css">
</head>
<body class="background">
<div class="container-form" >
    <?php global $order_id;?>
    <form action="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=payment&order_id=<?= $order_id ?>"
    method="post">
        <div class="form-contents">
            <a href="<?= BASE_URL ?>index.php"><i class="fa-solid fa-house"> صفحه اصلی</i></a>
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
            <p>درگاه پرداخت را انتخاب کنید</p>
            <?php
            global $payments;
            if(isset($payments)):
            foreach($payments as $key => $value):?>
            <input type="radio" id="payment" name="payment" value="<?= $key ?>">
            <label for="payment"><?= $value ?></label><br>
            <?php
            endforeach;
            endif;
            ?>
            <button>پرداخت</button>
        </div>
    </form>
</div>
</body>
</html>