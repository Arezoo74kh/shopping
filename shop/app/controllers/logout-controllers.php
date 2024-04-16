<?php
session_start();
unset($_SESSION['loggedAdmin']);
unset($_SESSION['username']);
unset($_SESSION['loggedUser']);
unset($_SESSION['userId']);

header("location:../../../index.php");
