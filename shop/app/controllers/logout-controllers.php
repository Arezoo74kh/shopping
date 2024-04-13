<?php
session_start();
unset($_SESSION['loggedAdmin']);
unset($_SESSION['username']);
unset($_SESSION['loggedUser']);

header("location:../../../index.php");
