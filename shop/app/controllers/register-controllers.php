<?php
include_once __DIR__ . "/../../../utilities/helpers.php";
include_once __DIR__ . "/../models/register-model.php";

$action = isset($_GET['action']) ? $_GET['action'] : null;

if ($action == 'register') {
    $e = false;
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if(empty($_POST["username"]) ||  empty($_POST["password"]) || empty($_POST["confirmPassword"]) ){
            $e = "فیلدها را به درستی وارد کنید";
            return include_once "../views/register/register.php";
        }else if ($_POST["password"] !== $_POST["confirmPassword"] ){
            $e = "تاییدیه پسورد را به درستی وارد کنید";
            return include_once "../views/register/register.php";
        }else{
            addUser($_POST);
            header("location:login-controllers.php");
            exit();
        }
    }
}else{
    return include_once "../views/register/register.php";
}