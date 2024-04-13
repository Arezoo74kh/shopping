<?php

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

function validateImg($image)
{
    if ($image == 'empty-image') return "تصویر انتخاب نشده است";

    if ($image == 'error-image-size') return "حجم فایل زیاد است.";

    if ($image == 'error-not-image') return "فایل انتخاب شده شما تصویر نیست.";

    if ($image == 'error-image-type') return "فقط فایل های webp,jpg,png,jpeg,gif برای آپلود مجاز است.";

    if ($image == 'error-image-upload') return "خطایی در آپلود وجود دارد";

    return false;
}