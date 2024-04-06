<?php
include_once "../../utilities/helpers.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ورود کاربران</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>shop/public/css/style.css">
</head>
<body class="background">
    <div class="container-form" >
            <form action="" method="post">
                <div class="form-contents">
                    <a href="<?= BASE_URL ?>index.php"><i class="fa-solid fa-house"> صفحه اصلی</i></a>
                    <div class="form-logo">
                    <img src="<?= BASE_URL ?>shop/public/images/logo.webp" alt="">
                </div>
                    <div class="form-title"> لطفا نام کاربری خود را وارد کنید</div>
                    <input type="text">
                    <div class="form-title"> لطفا پسورد خود را وارد کنید</div>
                    <input type="text">
                    <button>ورود</button>
                </div>
            </form>
    </div>
</body>
</html>