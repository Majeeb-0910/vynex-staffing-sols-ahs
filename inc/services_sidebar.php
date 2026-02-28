<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="col-xl-4 col-lg-5 order-box-2">
    <div class="service-details__sidebar">

        <div class="view-all-service" data-aos="slide-up" data-aos-easing="linear"
            data-aos-duration="1000">
            <ul class="service-pages">
                <li class="<?= ($currentPage == 'information-technology.php') ? 'active' : '' ?>">
                    <a href="information-technology.php">
                        Information Technology <span class="icon-next-1"></span>
                    </a>
                </li>
                <li class="<?= ($currentPage == 'finance-and-banking.php') ? 'active' : '' ?>">
                    <a href="finance-and-banking.php">
                        Financial & Banking <span class="icon-next-1"></span>
                    </a>
                </li>
                <li class="<?= ($currentPage == 'automotive.php') ? 'active' : '' ?>">
                    <a href="automotive.php">
                        Automotive <span class="icon-next-1"></span>
                    </a>
                </li>
                <li class="<?= ($currentPage == 'manufacturing-and-constructions.php') ? 'active' : '' ?>">
                    <a href="manufacturing-and-constructions.php">
                        Manufacturing & Construction <span class="icon-next-1"></span>
                    </a>
                </li>
                <li class="<?= ($currentPage == 'pharmaceutical.php') ? 'active' : '' ?>">
                    <a href="pharmaceutical.php">
                        Pharmaceutical <span class="icon-next-1"></span>
                    </a>
                </li>
                <li class="<?= ($currentPage == 'healthcare.php') ? 'active' : '' ?>">
                    <a href="healthcare.php">
                        Healthcare <span class="icon-next-1"></span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="service-details-contact-info" data-aos="slide-up" data-aos-easing="linear"
            data-aos-duration="1000">
            <div class="sidebar-info-box-bg"
                style="background-image: url(assets/images/services/vynex-staffing-solutions-services-need-help.jpg);"></div>
            <h3>Need Help?</h3>
            <p>Prefer speaking directly instead of submitting a form? Call Vynex Staffing Solutions corporate office and we will connect you with a recruitment specialist today.
            </p>
            <h2><a href="tel:+918978989170">(+91) 8978 989 170 </a></h2>
        </div>
    </div>
</div>
