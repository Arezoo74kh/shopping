<?php
include __DIR__ . "/../../controllers/home-product-controllers.php";
include_once __DIR__ . "/../../utilities/helpers.php"
?>

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <title>طراحی قالب</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>shop/public/css/style.css">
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
        <img id="header-image" src="<?= BASE_URL ?>shop/public/images/logo.webp" alt="لوگو">
    </div>
    <div id="header-l" class="col-4">
        <div id="icon-user">
            <a href="<?= BASE_URL ?>shop/app/views/login/login.php"> <i class="fa-regular fa-user"></i></a>
        </div>
        <div id="icon-basket">
            <a href=""><i class="fa fa-basket-shopping"></i></a>
        </div>
        <div id="text-basket">
            <div id="text1-basket">سبد خرید</div>
            <div id="text2-basket"> سبد خرید خالی است</div>
        </div>
    </div>
</header>
<nav>
    <div class="navbar">
        <a href="<?= BASE_URL ?>index.php">صفحه اصلی</a>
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

<div class="new-products">
    <?php
    global $searchResult;
    if($searchResult):
        foreach($searchResult as $product) :
            ?>
            <div class="new-product-category">
                <div class="new-product">
                    <div class="new-product-section1">
                        <div class="section1-top">
                            <!--<div class="discount">5%</div>-->
                        </div>
                        <div class="new-product-img">
                            <img src="<?= BASE_URL ?>admin/<?= $product["image"] ?>" alt="">
                        </div>
                    </div>
                    <div class="new-product-section2">
                        <div class="section2">
                            <div class="section2-title">
                                <a href=""><?= $product["title"] ?></a>
                            </div>
                            <div class="section2-bottom">
                                <div class="section2-bottom-r">
                                    <button>
                                        <a href="" class="fa-regular fa-eye"></a>
                                    </button>
                                </div>
                                <div class="section2-bottom-l">
                                    <a href="" class="price1"> <?= $product["price"] ?>   تومان   </a>
                                    <br>
                                    <!-- <a href=""  class="price2">3,040,000 تومان</a>-->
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
                    <img src="<?= BASE_URL ?>shop/public/images/logooo.png" alt="">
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
                <img src="<?= BASE_URL ?>shop/public/images/footer-logo.png" alt="">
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


</body>
</html>