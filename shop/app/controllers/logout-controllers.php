<?php
session_start();
unset($_SESSION['loggedAdmin']);
unset($_SESSION['username']);
unset($_SESSION['loggedUser']);
unset($_SESSION['userId']);
unset($_SESSION['total_price']);
unset($_SESSION['total_quantity']);

header("location:../../../index.php");
