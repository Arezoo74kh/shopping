<?php
include_once "../../utilities/helpers.php";
include_once "../models/category-model.php";
include_once "../utilities/upload-image.php";


$action = $_GET['action'];

if ($action=='add') {
    $e = false;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!$_POST["title"] != "") {
            $e = "عنوان را وارد کنید";
            return include "../views/categories/category-add.php";
        }
        $_POST['status'] = (!$_POST['status']) ? 0 : 1;
        $_POST['parent_id'] = @$_POST['parent_id'] ? $_POST['parent_id'] : NULL;
        $image = uploadImage('categories');

        $e = validateImg($image);

        if ($e) {
            $rows = $_SESSION['parents'];
            return include "../views/categories/category-add.php";
        }

        $_POST['image'] = $image;

        addCategory($_POST);
        header("location:category-controllers.php?action=all");
        exit();
    }else{
        $rows = getParentCategories();
        $_SESSION['parents'] = $rows;
        return include "../views/categories/category-add.php";
    }
    }

if ($action == 'all') {
    $rows = getCategories();
    return include "../views/categories/category-read.php";
}

if ($action=='edit') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if($_FILES['fileToUpload']['name'] != ''){
                $image = uploadImage('categories');
                $e = false;
                $e = validateImg($image);

                if ($e) {
                    $rows = $_SESSION['parents'];
                    return include "../views/categories/category-update.php";
                }
                $_POST['image'] = $image;

                $category = getCategoryById($_GET['id']);
                $path = $category['image'];
                unlink( "../" . $path);
            }
            $_POST['parent_id'] = $_POST['parent_id'] != 0 ? $_POST['parent_id'] : NULL;
            $category = updateCategory($_GET['id'] , $_POST);
            header("location:category-controllers.php?action=all");
            exit;
        }else{
        $category = getCategoryById($_GET['id']);
        $rows = getParentCategories();
        return include "../views/categories/category-update.php";
    }
}

if ($action=='delete') {
    $category = getCategoryById($_GET['id']);
    $path = $category['image'];
    $result = deleteCategory($_GET['id']);
    if($result)
    {
        unlink( "../" . $path);
        header("location:category-controllers.php?action=all");
        exit;
    }
    $e="حذف انجام نشد";
    include "../views/categories/category-read.php";
}

if ($action == 'search') {
    $key = $_POST['key'];
    $searchResult = getCategoryBySearch($key);
    include "../views/categories/category-search.php";
}

die('مسیر پیدا نشد...');





