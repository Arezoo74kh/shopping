<?php
if(isset($_SERVER['HTTP_REFERER'])) {
    session_start();
} else {
    if(!isset($_SESSION['loggedUser']) || $_SESSION['loggedUser'] !== true){
        header('Location: ../../controllers/login-controllers.php');
        exit;}
}
include_once __DIR__ . "/../../utilities/helpers.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>صفحه مشتری</title>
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
            <div class="form-title" style="background-color: #D71921; color: white; border-radius: 20%">
                <?php
                if(isset($e) && $e!=""):
                    ?>
                    <?=$e;?>
                <?php
                endif;
                ?>
            </div>
            <div class="form-title"> <?= $_SESSION['username'] ?> عزیز خوش آمدید </div>
        </div>
    </form>
</div>
</body>
</html>