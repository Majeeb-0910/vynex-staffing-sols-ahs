<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>


<!--Start Header-->
<div class="header-style2">
    <div class="auto-container">
        <div class="outer-box">

            <!--Start Header Left-->
            <div class="header-style2__middle">
                <div class="nav-outer style1 clearfix">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler">
                        <div class="inner">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </div>
                    </div>
                    <!-- Main Menu -->
                    <nav class="main-menu style2 navbar-expand-md navbar-light">
                        <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            <ul class="navigation clearfix">
                                <li class="<?= ($currentPage == 'index.php') ? 'current' : '' ?>"><a href="index.php">Home</a></li>
                                <li class="<?= ($currentPage == 'about.php') ? 'current' : '' ?>"><a href="about.php">About</a></li>
                                <!-- <li class="dropdown"><a href="#">Elements</a>
                                    <div class="megamenu">
                                        <div class="row clearfix">
                                            <div class="col-xl-6 column">
                                                <ul>
                                                    <li>
                                                        <a href="about-element-1.php">About Block 01</a>
                                                    </li>
                                                    <li>
                                                        <a href="about-element-2.php">About Block 02</a>
                                                    </li>
                                                    <li>
                                                        <a href="service-element-1.php">
                                                            Service Block 01
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="service-element-2.php">
                                                            Service Block 02
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="service-element-3.php">
                                                            Service Block 03
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="news-element-1.php">
                                                            News Block 01
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="news-element-2.php">
                                                            News Block 02
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="news-element-3.php">
                                                            News Block 03
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-xl-6 column">
                                                <ul>
                                                    <li>
                                                        <a href="team-element-1.php">
                                                            Team Block 01
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="team-element-2.php">
                                                            Team Block 02
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="team-element-3.php">
                                                            Team Block 03
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="testimonial-element-1.php">
                                                            Testimonials Block 01
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="testimonial-element-2.php">
                                                            Testimonials Block 02
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="partner-element-1.php">
                                                            Partner Block 01
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="faq-element-1.php">
                                                            FAQ'S Block 01
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="contact-element-1.php">
                                                            Contact Block
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </li> -->
                                <li class="dropdown <?= ($currentPage == 'services.php' || $currentPage == 'information-technology.php' || $currentPage == 'finance-and-banking.php' || $currentPage == 'automotive.php' || $currentPage == 'manufacturing-and-constructions.php' || $currentPage == 'pharmaceutical.php' || $currentPage == 'healthcare.php') ? 'current' : '' ?>"><a href="#">Services</a>
                                    <ul>
                                        <li><a href="services.php">View All Services</a></li>
                                        <li><a href="information-technology.php">Information Technology</a></li>
                                        <li><a href="finance-and-banking.php">Financial & Banking</a>
                                        </li>
                                        <li><a href="automotive.php">Automotive</a></li>
                                        <li><a href="manufacturing-and-constructions.php">Manufacturing & Constructions</a></li>
                                        <li><a href="pharmaceutical.php">Pharmaceutical</a></li>
                                        <li><a href="healthcare.php">Healthcare</a></li>
                                    </ul>
                                </li>
                                <li class="<?= ($currentPage == 'contact.php') ? 'current' : '' ?>"><a href="contact.php">Contact</a></li>
                            </ul>
                        </div>
                    </nav>
                    <!-- Main Menu End-->
                </div>
            </div>
            <!--End Header Left-->

        </div>
    </div>
</div>
<!--End header-->
<!--Sticky Header-->
<div class="sticky-header">
    <div class="container">
        <div class="clearfix">
            <!--Logo-->
            <div class="logo_container">
                <div class="logo float-left logo-box-style2">
                    <a href="index.php" class="img-responsive">
                        <img src="assets/images/resources/logo.png" alt="" title="">
                    </a>
                </div>
            </div>
            <!--Right Col-->
            <div class="right-col float-right">
                <!-- Main Menu -->
                <nav class="main-menu clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                </nav>
            </div>
        </div>
    </div>
</div>
<!--End Sticky Header-->
<!-- Mobile Menu  -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><span class="icon fa fa-times-circle"></span></div>
    <nav class="menu-box">
        <div class="nav-logo"><a href="index.php"><img src="assets/images/resources/mobilemenu-logo.png"
                    alt="" title=""></a></div>
        <div class="menu-outer">
            <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        </div>
        <!--Social Links-->
        <div class="social-links">
            <ul class="clearfix">
                <li><a href="#"><span class="fab fa fa-facebook-square"></span></a></li>
                <li><a href="#"><span class="fab fa fa-twitter-square"></span></a></li>
                <li><a href="#"><span class="fab fa fa-pinterest-square"></span></a></li>
                <li><a href="#"><span class="fab fa fa-google-plus-square"></span></a></li>
                <li><a href="#"><span class="fab fa fa-youtube-square"></span></a></li>
            </ul>
        </div>
    </nav>
</div>
<!-- End Mobile Menu -->
