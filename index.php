<?php
include_once __DIR__ . "/utilities/helpers.php";
include_once __DIR__ . "/shop/app/controllers/home-category-controllers.php";
include_once __DIR__ . "/shop/app/controllers/home-product-controllers.php";
include_once __DIR__ . "/shop/app/controllers/home-basket-controllers.php";
?>

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <title>طراحی قالب</title>
    <link rel="stylesheet" href="shop/public/css/style.css">
</head>
<body>
<header id="header-main" class="col-12">
    <div id="header-r" class="col-4">
        <form id="form-search" action="<?= BASE_URL ?>shop/app/controllers/product-search-controllers.php?action=search"
              method="post" style="display: flex">
            <input type="search" name="key" placeholder="محصول خود را جستجو نمایید...">
            <button type="submit" aria-label="جستجو" title="جستجو">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    <div id="header-c" class="col-4">
        <img id="header-image" src="shop/public/images/logo.webp" alt="لوگو">
    </div>
    <div id="header-l" class="col-4">
        <div id="icon-user">
            <a href="<?= BASE_URL ?>shop/app/controllers/login-controllers.php"><i class="fa-regular fa-user"></i></a>
            <?php
                if(isset($_SESSION['username'])):
            ?>
               <?= $_SESSION['username'] ?> عزیز خوش آمدید
               <a href="<?= BASE_URL ?>shop/app/controllers/logout-controllers.php" style="font-size: 18px">logout</a>
            <?php endif;?>
        </div>
        <div id="icon-basket">
            <?php
            if(isset($_SESSION['userId'])):
            ?>
            <a href="<?= BASE_URL ?>shop/app/controllers/basket-controllers.php?action=basket&userId=<?= $_SESSION['userId']?>"><i class="fa fa-basket-shopping"></i></a>
            <?php
            else:?>
            <a href=""><i class="fa fa-basket-shopping"></i></a>
            <?php
            endif;
            ?>
        </div>
        <div id="text-basket">
            <div id="text1-basket">سبد خرید</div>
            <?php
            global $basket;
            if($basket):
            ?>
            <div id="text2-basket"> سبد خرید <?= $basket['countProduct']?> محصول دارد</div>
            <?php
            else:?>
            <div class="more">
                <div id="text2-basket"> سبد خرید خالی است</div>
            </div>
        </div>
        <?php
        endif;
        ?>
    </div>
</header>
<nav>
    <div class="navbar">
        <a href="#">صفحه اصلی</a>
        <div class="dropdown">
            <button class="drop">محصولات
                <i class="fa fa-caret-down"></i>
            </button>
            <div class="dropdown-content">
                <div class="row">
                    <div class="column">
                        <h3>مبلمان اداری</h3>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>صندلی اداری</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>میز اداری</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>مبل اداری</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>بایگانی اداری</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>تجهیزات اداری</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>پارتیشن</a>
                    </div>
                    <div class="column">
                        <h3>لوازم خانگی</h3>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>آبمیوه گیری</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>جاروبرقی </a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>ترازو وزن کش </a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>اتو بخار</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>اسپرسوساز</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>اسنک پز</a>
                    </div>
                    <div class="column">
                        <h3>مبلمان منزل</h3>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>مبل</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>میز خانگی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>کمد و قفسه</a>
                    </div>
                    <div class="column">
                        <h3>فضای باز</h3>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>تجهیزات و لوازم مسافرتی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>ست میز و صندلی باغی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>صندلی باغی و محوطه</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>صندلی مسافرتی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>مبل باغی و محوطه</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>مبلمان حصیر بافت</a>
                    </div>
                    <div class="column">
                        <h3>رستورانی</h3>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>کاناپه رستورانی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>صندلی رستوران و کافی شاپ</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>میز رستوران و کافی شاپ</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>صندلی بار رستورانی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>ست غذاخوری رستورانی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>ست مبلمان رستورانی</a>
                    </div>
                    <div class="column">
                        <h3>نردبان</h3>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>نردبان خانگی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>نردبان صنعتی</a>
                        <a href="#"> <i class="fa-solid fa-grip-lines-vertical"></i>نردبان مخابراتی</a>
                    </div>
                </div>
            </div>
        </div>
        <a href="#">تماس با ما</a>
        <a href="#">درباره ما</a>
        <a href="#">مقالات</a>
        <a href="#">قوانین و مقررات</a>
    </div>
</nav>
<div class="slideshow-container">

    <div class="mySlides fade">
        <img src="shop/public/images/header1.webp" style="width:100%">
    </div>

    <div class="mySlides fade">
        <img src="shop/public/images/header3.webp" style="width:100%">
    </div>

    <div class="mySlides fade">
        <img src="shop/public/images/header2.webp" style="width:100%">
    </div>

</div>
<br>

<div class="dots">
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div>

<div class="section-title">
    <div class="title" >
        <span class="solid"></span>
        <h1 class="title1">محصولات</h1>
        <h1 class="title2">چهارسوق</h1>
    </div>
</div>

<div id="container-products">
    <div id="background-products">
        <div class="product-type">
            <?php
            global $categories;
            if($categories):
            foreach($categories as $category) :
            ?>
            <div class="product-category">
                <div class="product">
                    <img src=" admin/<?= $category["image"] ?>" alt="">
                </div>
                <div class="product-description">
                    <div class="product-title">
                        <a href=""><?= $category["title"] ?></a>
                    </div>
                    <div class="more">
                        <a href="<?= BASE_URL?>shop/app/controllers/products-by-category-controllers.php?action=products&category_id=<?=$category["category_id"]?>">مشاهده بیشتر ></a>
                    </div>
                </div>
            </div>
            <?php
            endforeach;
            else:?>
                <div class="more">
                    <a href="">دسته بندی ای وجود ندارد</a>
                </div>
            <?php
            endif;
            ?>
        </div>
    </div>
</div>

<div class="container-new-products">
    <div style="width: 30%;">
        <img style="width: 100%" src="shop/public/images/new-products.webp" alt="">
    </div>
    <div style="width: 70%; margin: auto">
        <div class="explain">
            <a href="">< مشاهده بیشتر</a>
        </div>
        <div class="new-products">
            <?php
            global $products;
            if($products):
            foreach($products as $product) :
            ?>
            <div class="new-product-category">
                <div class="new-product">
                    <div class="new-product-section1">
                        <div class="section1-top">
<!--                            <div class="discount">5%</div>-->
                        </div>
                        <div class="new-product-img">
                            <img src=" admin/<?= $product["image"] ?>" alt="">
                        </div>
                    </div>
                    <div class="new-product-section2">
                        <div class="section2">
                            <div class="section2-title">
                                <a href=""><?= $product["title"] ?></a>
                            </div>
                            <div class="section2-bottom">
                                <div class="section2-bottom-r">
                                    <a href="<?= BASE_URL ?>shop/app/controllers/check-login-controllers.php?product_id=<?= $product['product_id']?>"
                                       class= "fa-regular fa-plus"></a>
                                </div>
                                <div class="section2-bottom-l">
                                    <a href="" class="price1"> <?= $product["price"] ?>   تومان   </a>
                                    <br>
<!--                                    <a href=""  class="price2">3,040,000 تومان</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            endforeach;
            else:?>
                <div class="more">
                    <a href="">محصولی وجود ندارد</a>
                </div>
            <?php
            endif;
            ?>
        </div>
    </div>
</div>
<div id="banner">
    <div id="banner-r">
        <a href=""><img src="shop/public/images/banner1.webp" alt=""></a>
    </div>
    <div id="banner-l">
        <a href=""><img src="shop/public/images/banner2.webp" alt=""></a>
    </div>
</div>

<!--<div class="container-new-products">-->
<!--    <div style="width: 30%;">-->
<!--        <img style="width: 100%" src="shop/public/images/discount.webp" alt="">-->
<!--    </div>-->
<!--    <div style="width: 70%; margin: auto">-->
<!--        <div class="explain">-->
<!--            <a href="">< مشاهده بیشتر</a>-->
<!--        </div>-->
<!--        <div class="new-products">-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">5%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product1.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">خردکن 7 کاره کاخلر</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">2,900,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">3,040,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">3%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product2.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href=""> چای ساز کاخلر مدل KH-7710</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">3,500,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">3,600,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">7%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product3.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">پلوپز دیجیتال کاخلر</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">3,900,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">4,200,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">8%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product4.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">آون توستر کاخلر مدل KH-1110</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">5,800,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">6,300,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">13%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product5.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">ساندویچ ساز کاخلر مدل KH-213</a>-->
<!--                                <br>-->
<!--                                <a href="" style="font-size: 14px">سه عدد سینی</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">2,960,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">3,400,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">4%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product6.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">ساندویچ ساز کاخلر مدل KH-212</a>-->
<!--                                <br>-->
<!--                                <a href="" style="font-size: 14px">دو عدد سینی</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">2,500,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">2,600,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">9%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product7.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">اسپرسو ساز 6 کاره کاخلر KH-3320-SB</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">8,200,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">9,000,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">4%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product8.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">اتو بخار کاخلر مدل kh-812</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">2,490,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">2,600,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">3%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product9.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">آبمیوه گیری چند کاره کاخلر مدل KH-1180</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">5,150,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">5,300,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="new-product-category">-->
<!--                <div class="new-product">-->
<!--                    <div class="new-product-section1">-->
<!--                        <div class="section1-top">-->
<!--                            <div class="discount">5%</div>-->
<!--                        </div>-->
<!--                        <div class="new-product-img">-->
<!--                            <img src="shop/public/images/new-product10.webp" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="new-product-section2">-->
<!--                        <div class="section2">-->
<!--                            <div class="section2-title">-->
<!--                                <a href="">آبمیوه گیری چند کاره کاخلر مدل kh-1179</a>-->
<!--                            </div>-->
<!--                            <div class="section2-bottom">-->
<!--                                <div class="section2-bottom-r">-->
<!--                                    <button>-->
<!--                                        <a href="" class="fa-regular fa-eye"></a>-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                                <div class="section2-bottom-l">-->
<!--                                    <a href="" class="price1">5,033,000 تومان</a>-->
<!--                                    <br>-->
<!--                                    <a href=""  class="price2">5,300,000 تومان</a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<div class="section-title">
    <div class="title" >
        <span class="solid"></span>
        <h1 class="title1">برخی</h1>
        <h1 class="title2" style="margin-right: 110px">برند ها</h1>
    </div>
</div>

<div class="logo-container">
    <div class="logos">
        <img src="shop/public/images/logo1.webp" alt="">
        <img src="shop/public/images/logo2.webp" alt="">
        <img src="shop/public/images/logo3.webp" alt="">
        <img src="shop/public/images/logo4.webp" alt="">
        <img src="shop/public/images/logo5.webp" alt="">
        <img src="shop/public/images/logo6.webp" alt="">
        <img src="shop/public/images/logo7.webp" alt="">
        <img src="shop/public/images/logo8.webp" alt="">
        <img src="shop/public/images/logo9.webp" alt="">
        <img src="shop/public/images/logo10.webp" alt="">
        <img src="shop/public/images/logo1.webp" alt="">
        <img src="shop/public/images/logo2.webp" alt="">
        <img src="shop/public/images/logo3.webp" alt="">
        <img src="shop/public/images/logo4.webp" alt="">
        <img src="shop/public/images/logo5.webp" alt="">
        <img src="shop/public/images/logo6.webp" alt="">
    </div>
</div>

<div class="section-title">
    <div class="title" >
        <span class="solid"></span>
        <h1 class="title1">مقالات</h1>
    </div>
</div>

<div class="container-articles">
    <div class="explain">
        <a href="">< مشاهده بیشتر</a>
    </div>
    <div class="background-articles">
        <div class="new-articles">
            <div class="new-article-category">
                <div class="new-article">
                    <div class="new-article-section1">
                        <img src="shop/public/images/article1.webp" alt="">
                        <div class="date"><i class="fa-regular fa-calendar-days"></i> 1402/12/07 </div>
                    </div>
                    <div class="new-article-section2">
                        <div class="section2-title">
                            <a style="font-size: 20px" href="">خرید نردبان در کرج</a>
                        </div>
                        <br>
                        <div class="section2-title">
                            <a style="font-size: 16px" href="">اگر به دنبال خرید یک نردبان خوب و با کیفیت برای...</a>
                        </div>
                        <br>
                        <div class="explain">
                            <a style="font-size: 16px" href="">< مشاهده بیشتر</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="new-article-category">
                <div class="new-article">
                    <div class="new-article-section1">
                        <img src="shop/public/images/article2.webp" alt="">
                        <div class="date"><i class="fa-regular fa-calendar-days"></i> 1402/11/29 </div>
                    </div>
                    <div class="new-article-section2">
                        <div class="section2-title">
                            <a style="font-size: 20px" href="">فروشگاه صندلی گیمینگ در کرج</a>
                        </div>
                        <br>
                        <div class="section2-title">
                            <a style="font-size: 16px" href="">فروشگاه صندلی گیمینگ در کرج</a>
                        </div>
                        <br>
                        <div class="explain">
                            <a style="font-size: 16px" href="">< مشاهده بیشتر</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="new-article-category">
                <div class="new-article">
                    <div class="new-article-section1">
                        <img src="shop/public/images/article3.webp" alt="">
                        <div class="date"><i class="fa-regular fa-calendar-days"></i> 1402/11/25 </div>
                    </div>
                    <div class="new-article-section2">
                        <div class="section2-title">
                            <a style="font-size: 20px" href="">صندلی مناسب کمردرد</a>
                        </div>
                        <br>
                        <div class="section2-title">
                            <a style="font-size: 16px" href="">صندلی مناسب کمردرد</a>
                        </div>
                        <br>
                        <div class="explain">
                            <a style="font-size: 16px" href="">< مشاهده بیشتر</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="new-article-category">
                <div class="new-article">
                    <div class="new-article-section1">
                        <img src="shop/public/images/logo.webp" alt="">
                        <div class="date"><i class="fa-regular fa-calendar-days"></i> 1402/11/07 </div>
                    </div>
                    <div class="new-article-section2">
                        <div class="section2-title">
                            <a style="font-size: 20px" href="">نمایندگی راحتیران</a>
                        </div>
                        <br>
                        <div class="section2-title">
                            <a style="font-size: 16px" href="">نمایندگی نیلپر در کرج</a>
                        </div>
                        <br>
                        <div class="explain">
                            <a style="font-size: 16px" href="">< مشاهده بیشتر</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="new-article-category">
                <div class="new-article">
                    <div class="new-article-section1">
                        <img src="shop/public/images/article5.webp" alt="">
                        <div class="date"><i class="fa-regular fa-calendar-days"></i> 1402/10/30 </div>
                    </div>
                    <div class="new-article-section2">
                        <div class="section2-title">
                            <a style="font-size: 20px" href="">خرید مبلمان ست اداری</a>
                        </div>
                        <br>
                        <div class="section2-title">
                            <a style="font-size: 16px" href="">خرید مبلمان ست اداری امری مهم و حیاتی برای...</a>
                        </div>
                        <br>
                        <div class="explain">
                            <a style="font-size: 16px" href="">< مشاهده بیشتر</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="about">
    <img src="shop/public/images/about.webp" alt="">
    <div style="display: flex; z-index: 2; position: absolute; width: 80%">
        <div id="description">
            <h2>درباره فروشگاه چهارسوق</h2>
            <p>
                فروشگاه چهارسوق، یک مرجع معتبر برای خرید انواع مبلمان اداری، خانگی و رستورانی است. با تجربه‌ای بیش از چند سال در صنعت، ما در سال 1396 تأسیس شدیم و به مشتریانمان خدماتی حرفه‌ای و کیفیت بالا ارائه می‌دهیم.
            </p>
            <p>            در فروشگاه چهارسوق، ما بهترین انتخاب‌ها را در زمینه مبلمان اداری، خانگی و رستورانی ارائه می‌دهیم. از صندلی‌ها و میزهای اداری برای فضاهای کاری، تا مبلمان خانگی با طراحی‌های مدرن و راحت، و مبلمان منحصر به فرد برای رستورانی و کافه‌ها، همه محصولات ما با استفاده از مواد با کیفیت و با رعایت استانداردهای صنعتی ساخته می‌شوند.</p>
        </div>
        <div id="logo">
            <img style="width: 250px; margin: 80px 200px 0 0" src="shop/public/images/logooo.png" alt="">
        </div>
    </div>
</div>

<footer>
    <div class="footer-top">
        <div class="footer-top-container">
            <div class="footer-top-r">
                <div class="footer-top-r-contents">
                    <div class="box-r">
                        <div class="box-r-container">
                            <i class="fa-solid fa-link" style="font-size: 20px; color: white"> لینک های سریع </i>
                            <br><br>
                            <div class="align">
                                <div class="align-a">
                                    <a href="">صفحه اصلی</a>
                                    <br>
                                    <a href="">تماس با ما</a>
                                    <br>
                                    <a href="">درباره ما</a>
                                </div>
                                <div class="align-a">
                                    <a href="">محصولات</a>
                                    <br>
                                    <a href="">محصولات جدید</a>
                                    <br>
                                    <a href="">مقالات</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-l">
                        <div class="box-l-container">
                            <i class="fa-solid fa-network-wired" style="font-size: 20px"> شبکه های اجتماعی </i>
                            <br>
                            <a href=""><i class="fa-brands fa-whatsapp"></i></a>
                            <br>
                            <a href=""><i class="fa-brands fa-instagram"></i></a>
                            <br>
                            <a href=""><i class="fa-brands fa-telegram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-top-c">
                <div class="footer-top-c-contents">
                    <img src="shop/public/images/logooo.png" alt="">
                    <br>
                    <i class="fa-solid fa-location-dot">  آدرس : کرج سه راه گوهردشت جنب پل </i>
                    <br>
                </div>
                <div class="footer-top-c-contents2" style="display: flex">
                    <i style="padding-top: 20px" class="fa-solid fa-phone"> تلفن : </i>
                    <p class="phone">09389614143</p>
                    <p class="phone">09125884392</p>
                </div>
            </div>
            <div class="footer-top-l">
                <img src="shop/public/images/footer-logo.png" alt="">
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <div class="footer-bottom-r">
                کلیه حق و حقوق وب سایت برای چهار سوق محفوظ است.
            </div>
            <div class="footer-bottom-l">
                <i class="fa-regular fa-copyright"></i>
                2024 - <a href="">این وب سایت توسط آرزو خراس طراحی شده است <i class="fa-solid fa-face-smile"></i> </a>
            </div>
        </div>
    </div>
</footer>

<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex-1].style.display = "block";
        dots[slideIndex-1].className += " active";
        setTimeout(showSlides, 3000); // Change image every 3 seconds
    }
</script>

</body>
</html>