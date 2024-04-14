<?php
session_start();
if(!isset($_SESSION['loggedAdmin']) || $_SESSION['loggedAdmin'] !== true){
    header('Location: ../shop/app/controllers/login-controllers.php');
    exit;
}
include_once "../utilities/helpers.php";
include_once "header.php";
include_once "views/tpl/index-tpl.php"
?>


