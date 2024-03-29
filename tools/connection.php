<?php

session_start();
try{
    $connect=new PDO("mysql:host=localhost;dbname=db_store","root","");
}
catch(PDOException $error)
{
    echo $error->__toString();
}

$tbl_categories="categories";
?>
