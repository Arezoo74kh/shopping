<?php
header('Content-Type: text/html; charset=UTF-8');
const BASE_PATH = __DIR__;
const BASE_URL = 'http://localhost/shopping/';

function dd($data)
{
    echo "<pre>";
    print_r($data);
    return;
}

function siteUrl($uri = '')
{
    return BASE_URL . $uri;
}

function redirect($url)
{
    header('location:' . $url);
    return;
}


function uploadImage($dir)
{
    if (!$_FILES["fileToUpload"]["name"]) return 'empty-image';

    $target_dir = BASE_PATH . "../../admin/dist/img/uploads/" . $dir . "/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $new_path = substr($target_dir, strpos($target_dir, "dist/"));
    $name_file = basename($_FILES["fileToUpload"]["name"] ? $_FILES["fileToUpload"]["name"] : NULL);
    $hash_name_file = md5($name_file . microtime()) . substr($name_file, -5, 5);
    if ($name_file != NULL) {
        $target_file = $target_dir . $hash_name_file;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));


        $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        if (!$check) {
            return 'error-not-image';
        }


        if ($_FILES["fileToUpload"]["size"] > 500000) {
            return 'error-image-size';
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif" && $imageFileType != "webp") {
            return 'error-image-type';
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            return $new_path . $hash_name_file;
        } else {
            return 'error-image-upload';


        }
    }
}

function validateImg($image)
{
    if ($image == 'empty-image') return "تصویر انتخاب نشده است";

    if ($image == 'error-image-size') return "حجم فایل زیاد است.";

    if ($image == 'error-not-image') return "فایل انتخاب شده شما تصویر نیست.";

    if ($image == 'error-image-type') return "فقط فایل های webp,jpg,png,jpeg,gif برای آپلود مجاز است.";

    if ($image == 'error-image-upload') return "خطایی در آپلود وجود دارد";

    return false;
}

function validationAddress($data = [])
{
    if (!$_POST["state"] != "" || !$_POST["city"] != "" || !$_POST["address_line1"] != "" || !$_POST["address_line2"] != "" || !$_POST["postal_code"] != "" || !$_POST["number"] != "") {
        return "تمامی فیلدهارا وارد کنید";
    }

    $state = trim(filter_input(INPUT_POST, 'state', FILTER_SANITIZE_STRING));
    $city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_STRING);
    $address_line1 = filter_input(INPUT_POST, 'address_lin1', FILTER_SANITIZE_STRING);
    $address_line2 = filter_input(INPUT_POST, 'address_lin2', FILTER_SANITIZE_STRING);
    $postal_code = filter_input(INPUT_POST, 'postal_code', FILTER_SANITIZE_STRING);
    $number = filter_input(INPUT_POST, 'number', FILTER_SANITIZE_STRING);

    // Validation rules

    $state_pattern = "/^[\p{Arabic}\p{Latin}\s]+$/";
    $city_pattern = '/^[\u0600-\u06FF\s]{2,}$/';
    $address_line1_pattern ='/^[\u0600-\u06FF\d\s,.]{2,}$/';
    $address_line2_pattern ='/^[\u0600-\u06FF\d\s,.]{2,}$/';
    $postal_code_pattern = '/^\d{10}$/';
    $number_pattern = '/^0\d{10}$/';

// Validate form data

//    if (!preg_match($state_pattern, $state)) {
//        return "استان را به درستی وارد کنید";
//    }
//
//    if (!preg_match($city_pattern, $city)) {
//        return "شهر را به درستی وارد کنید";
//    }

//    if (!preg_match($address_line1_pattern, $address_line1)) {
//        return "سطر اول آدرس را به درستی وارد کنید";
//    }
//
//    if (!preg_match($address_line2_pattern, $address_line2)) {
//        return "سطر دوم آدرس را به درستی وارد کنید";
//    }

    if (!preg_match($postal_code_pattern, $postal_code)) {
        return "کد پستی را به درستی وارد کنید";
    }

    if (!preg_match($number_pattern, $number)) {
        return "شماره تماس را به درستی وارد کنید";
    }
    return "Validation is true";
}