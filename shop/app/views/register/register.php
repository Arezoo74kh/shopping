<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>shop/public/css/style.css">
</head>
<body class="background">
<div class="container-form" >
    <form action="<?= BASE_URL ?>shop/app/controllers/register-controllers.php?action=register" method="post">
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
            <div class="form-title">نام کاربری</div>
            <input type="text" name="username">
            <div class="form-title">پسورد</div>
            <input type="text" name="password">
            <div class="form-title">تکرار پسورد</div>
            <input type="text" name="confirmPassword">
            <button>ثبت نام</button>
        </div>
    </form>
</div>
</body>
</html>