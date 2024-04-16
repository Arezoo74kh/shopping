<?php
include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/login-model.php";

$action = isset($_GET['action']) ? $_GET['action'] : null;

if ($action == 'login') {
    $e = false;
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if (empty($_POST["username"]) || empty($_POST["password"])) {
            $e = "فیلدها را به درستی وارد کنید";
            return include_once "../views/login/login.php";
        }else{
            $redirect= login($_POST);
            if($redirect == null){
                $e = "کاربری با این مشخصات وجود ندارد";
                return include_once "../views/login/login.php";
            }elseif($redirect['role'] == 2){
                $_SESSION['loggedUser'] = true;
                $_SESSION['userId']=$redirect["id"];
                $_SESSION['username']=$redirect["username"];
                header("location:../../../index.php");
                exit();
            }elseif($redirect['role'] == 1){
                $_SESSION['loggedAdmin'] = true;
                $_SESSION['username']=$redirect["username"];
                header("location:../../../admin/index.php");
                exit();
            }
        }
    }
}else{
    return include_once "../views/login/login.php";
}



