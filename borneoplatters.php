<?php
require "koneksi.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENTRAL BORNEO PLATTERS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <!-- Header -->
    <header class="header" id="header">
        <nav class="nav container">
            <div class="nav__logo">
                <img src="image/logoatas.png" alt="">
            <h2 class="logo-text">
                <span class="black">CENTRAL BORNEO</span> <span class="red">PLATTERS</span>
            </h2>
            </div>

            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li>
                        <a href="#home" class="nav__link">Home</a>
                    </li>
                    <li>
                        <a href="#menu" class="nav__link">Menu</a>
                    </li>
                    <li>
                        <a href="#reviews" class="nav__link">Reviews</a>
                    </li>
                    <li>
                        <a href="#map" class="nav__link">Find Us</a>
                    </li>
                    <li>
                        <a href="#keranjang" class="nav__link" title="Keranjang Saya">
                        <i class="ri-shopping-cart-2-fill"></i>
                        </a>
                    </li>
                    <li>
                        <?php if(isset($_SESSION['user'])): ?>
                            <a class="nav__link" href="user/akun.php">
                            <i class="ri-user-fill"></i>
                            </a>
                            <?php else: ?>
                            <a class="nav__link" href="login.php">Login/Register</a>
                        <?php endif; ?>
                    </li>
                </ul>

                <!-- Theme button -->
                <i class="ri-moon-fill nav__theme" id="theme-button"></i>
            </div>
            
                <!-- Toggle button -->
                 <div class="nav__toggle" id="nav-toggle">
                    <i class="ri-menu-5-line"></i>
                </div>
        </nav>
    </header>

    <!-- MAIN -->
     <main class="main">

        <!-- HOME -->
        <section class="home section" id="home">
            <div class="home__container container grid">
                <div class="class home__data">
                    <div>
                        <h1 class="home__title">
                            <span class="black">Discover</span> <span class="red">Central Borneo</span> <span class="black">Culinary Treasures</span>
                        </h1>

                        <p class="home__description">
                            Jelajahi kekayaan cita rasa tradisional Kalimantan Tengah yang autentik dan menggugah selera.
                            Warisan kuliner yang diwariskan turun-temurun dari nenek moyang.
                        </p>

                        <a href="#menu" class="button">Order Now</a>
                    </div>

                    <div class="home__social">
                        <a href="https://chat.whatsapp.com/LbHwVbIoLu7JVfJsbhlFGU?mode=wwt" target="_blank" class="home__link">
                            <i class="ri-whatsapp-fill"></i>
                        </a>

                        <a href="https://www.instagram.com/si_a_team24" target="_blank" class="home__link">
                            <i class="ri-instagram-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="class home__image">
                    <img src="image/dayakhome.png" alt="image" class="home__img">

                    <p class="home__comment">
                        Nikmati cita rasa khas Bumi Tambun Bungai dalam setiap gigitan.
                    </p>
                </div>
            </div>
        </section>

    <!-- MENU CATEGORY  -->
     <section class="menu__section" id="menu">
        <h2 class="menu__title">OUR MENU</h2>
     <div class="kategori__container">
        <div class="kategori">
            <img src="https://images.unsplash.com/photo-1613653739328-e86ebd77c9c8?crop=entropy&cs=srgb&fm=jpg&q=85">
            <div class="kategori__content">
                <h3>MAKANAN</h3>
                <p>Jelajahi aneka makanan dengan citra rasa khas Bumi Tambun Bungai</p>
                <a href="" class="btn"><b>Lihat Semua</b></a>
            </div>
        </div>

        <div class="kategori">
            <img src="https://images.unsplash.com/photo-1613653739328-e86ebd77c9c8?crop=entropy&cs=srgb&fm=jpg&q=85">
            <div class="kategori__content">
                <h3>MINUMAN</h3>
                <p>Jelajahi aneka minuman dengan rempah-rempah rasa khas Bumi Tambun Bungai</p>
                <a href="" class="btn"><b>Lihat Semua</b></a>
            </div>
        </div>

        <div class="kategori">
            <img src="https://images.unsplash.com/photo-1613653739328-e86ebd77c9c8?crop=entropy&cs=srgb&fm=jpg&q=85">
            <div class="kategori__content">
                <h3>MAKANAN RINGAN</h3>
                <p>Jelajahi aneka cemilan dengan citra rasa khas Bumi Tambun Bungai</p>
                <a href="" class="btn"><b>Lihat Semua</b></a>
            </div>
        </div>
     </div>
    </section>

    <!-- REVIEW -->
     <section class="review section" id="reviews">
        <div class="reviews__container container grid">
            <div class="reviews__content">
                <h4 class="section__title">OUR REVIEWS</h4>
                <h2 class="section__title">What They Say?</h2>

                <div class="reviews__swiper">
                    <div>
                        <article class="reviews__card">
                            <div class="reviews__profile">
                                <img src="https://images.unsplash.com/photo-1613653739328-e86ebd77c9c8?crop=entropy&cs=srgb&fm=jpg&q=85" alt="image" class="reviews__photo">

                                <div class="reviews__data">
                                    <h3 class="reviews__name">Edi Susilo</h3>

                                    <div class="reviews__rating">
                                        <div class="reviews__stars">
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                        </div>

                                        <h3 class="reviews__number">5.0</h3>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="reviews__comment">
                                enak banget loh makanannya
                            </p>
                        </article>

                        <article class="reviews__card">
                            <div class="reviews__profile">
                                <img src="https://images.unsplash.com/photo-1613653739328-e86ebd77c9c8?crop=entropy&cs=srgb&fm=jpg&q=85" alt="image" class="reviews__photo">

                                <div class="reviews__data">
                                    <h3 class="reviews__name"></h3>

                                    <div class="reviews__rating">
                                        <div class="reviews__stars">
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                        </div>

                                        <h3 class="reviews__number">5.0</h3>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="reviews__comment">
                                enak banget loh makanannya
                            </p>
                        </article>

                        <article class="reviews__card">
                            <div class="reviews__profile">
                                <img src="https://images.unsplash.com/photo-1613653739328-e86ebd77c9c8?crop=entropy&cs=srgb&fm=jpg&q=85" alt="image" class="reviews__photo">

                                <div class="reviews__data">
                                    <h3 class="reviews__name"></h3>

                                    <div class="reviews__rating">
                                        <div class="reviews__stars">
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                        </div>

                                        <h3 class="reviews__number">5.0</h3>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="reviews__comment">
                                enak banget loh makanannya
                            </p>
                        </article>
                    </div>
                </div>
            </div>

            <div class="reviews__image">

            </div>
        </div>
     </section>


     <!-- FOOTER -->
      <footer class="footer">
        <div class="footer__container container grid">
            <div class="footer__data">
                <div class="footer__info">
                    <div class="footer__logo">
                        <img src="image/logobawah.png" alt="">
                    <h2 class="logo-text">
                        CENTRAL BORNEO PLATTERS
                    </h2>
                    </div>

                    <p class="footer__description">
                        Jelajahi kekayaan cita rasa tradisional Kalimantan Tengah yang autentik dan menggugah selera.<br> 
                        Warisan kuliner yang diwariskan turun-temurun dari nenek moyang.
                    </p>
                </div>

                <div class="footer__social">
                    <a href="https://chat.whatsapp.com/LbHwVbIoLu7JVfJsbhlFGU?mode=wwt" target="_blank" class="footer__social-link">
                        <i class="ri-whatsapp-fill"></i>
                    </a>

                    <a href="https://www.instagram.com/si_a_team24" target="_blank" class="footer__social-link">
                        <i class="ri-instagram-fill"></i>
                    </a>
                </div>
            </div>

            <div class="footer__newsletter">
                <div>
                    <h3 class="footer__title">Stay Connected?</h3>

                    <p>
                        Questions or feedback? we'd <br> love to hear from you.
                    </p>

                    <form action="" class="footer__form">
                        <input type="email" placeholder="Email address" class="footer__input">

                        <button type="submit" class="footer__button">
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <span class="footer__copy">
            &#169, All Rights Reserved By Kelompok 4
        </span>
      </footer>

    <!-- SCROLL UP -->
     <a href="#" class="scrollup" id="scrollup">
        <i class="ri-arrow-up-line"></i>
     </a>

    <!-- REMIX ICON -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- MAIN JS -->
     <script src="js/main.js"></script>
</body>
</html>