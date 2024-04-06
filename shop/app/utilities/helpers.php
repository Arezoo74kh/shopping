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