<?php
function uploadImage($dir)
{
    if (!$_FILES["fileToUpload"]["name"]) return 'empty-image';

    $target_dir = BASE_PATH . "/../dist/img/uploads/" . $dir . "/";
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