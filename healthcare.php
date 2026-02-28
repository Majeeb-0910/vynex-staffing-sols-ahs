<?php
$title = "Healthcare Staffing Solutions | Vynex Recruitment";
$description = "Vynex Staffing Solutions provides qualified healthcare professionals for hospitals, clinics, and medical organizations across sectors.";
include_once("inc/header/header.php");
?>
<!--Start breadcrumb area paroller-->
<section class="breadcrumb-area">
    <div class="breadcrumb-area-bg" style="background-image: url(assets/images/breadcrumb/vynex-staffing-solutions-about-banner.jpg);">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content">
                    <div class="title" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
                        <h2>Healthcare</h2>
                    </div>
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="services.php">Services</a></li>
                            <li class="active">Healthcare</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End breadcrumb area-->


<!--Start Service Details area -->
<section class="service-details-area">
    <div class="container">
        <div class="row">

            <!--Start Service Details Sidebar -->
            <?php
            include_once("inc/services_sidebar.php");
            ?>
            <!--End Service Details Sidebar -->

            <!--Start Service Details Content -->
            <div class="col-xl-8 col-lg-7 order-box-1">
                <div class="service-details__content">
                    <div class="img-box1">
                        <img src="assets/images/services/vynex-staffing-solutions-healthcare-service-2.jpg" alt="vynex-staffing-solutions-service-pharmaceutical" />
                    </div>

                    <div class="text-box1">
                        <h2>Healthcare</h2>
                        <p>
                            Vynex Staffing Solutions delivers specialized healthcare recruitment services supporting hospitals, clinics, and medical institutions. We connect qualified nurses, physicians, allied health professionals and administrative staff through structured screening and compliance processes. Our healthcare staffing solutions focus on quality patient care, workforce stability, and regulatory alignment across healthcare environments. We provide temporary, contract, and permanent healthcare talent to meet critical staffing demands. Vynex Staffing Solutions has supported healthcare organizations with reliable workforce solutions designed to strengthen operations and improve service delivery standards.
                        <p>
                            We understand the urgency and responsibility within healthcare staffing environments. Vynex Staffing Solutions provides carefully vetted professionals ready to deliver compassionate patient care and clinical excellence. From short term placements to long term workforce planning, our recruitment experts ensure seamless onboarding and credential verification. We support hospitals and healthcare facilities with scalable staffing models, helping them maintain operational continuity and high standards of medical service in dynamic healthcare settings.
                        </p>
                    </div>

                    <?php
                    include_once("inc/services_cta_cards.php");
                    ?>

                    <div class="text-box4">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="content-box">
                                    <h2>Service Benefits</h2>
                                    <p>Strategic talent solutions designed to drive performance and business growth.
                                    </p>
                                    <ul>
                                        <li>
                                            <span class="icon-checked"></span>Qualified industry professionals
                                        </li>
                                        <li>
                                            <span class="icon-checked"></span>Scalable workforce solutions
                                        </li>
                                        <li>
                                            <span class="icon-checked"></span> Data driven talent sourcing
                                        </li>
                                        <li>
                                            <span class="icon-checked"></span>Dedicated account support
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="img-box">
                                    <img src="assets/images/services/vynex-staffing-solutions-healthcare-service-3.jpg" alt="vynex-staffing-solutions-service-pharmaceutical" />
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="faq-style1__content">
                        <ul class="accordion-box">
                            <li class="accordion block active-block">
                                <div class="acc-btn active">
                                    <div class="icon-outer">
                                        <i class="icon-down-arrow"></i>
                                    </div>
                                    <h3>What types of healthcare professionals does Vynex provide?</h3>
                                </div>
                                <div class="acc-content current">
                                    <p>We supply registered nurses, physicians, lab technicians, pharmacists, healthcare administrators, medical coders, and allied health professionals for temporary, contract, and permanent roles.</p>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer">
                                        <i class="icon-down-arrow"></i>
                                    </div>
                                    <h3>How does Vynex ensure compliance and quality in healthcare hiring?</h3>
                                </div>
                                <div class="acc-content">
                                    <p>We conduct credential verification, background checks, skill assessments, and regulatory compliance screening to ensure every candidate meets healthcare industry standards.</p>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer">
                                        <i class="icon-down-arrow"></i>
                                    </div>
                                    <h3>Can Vynex handle urgent or bulk healthcare hiring requirements?</h3>
                                </div>
                                <div class="acc-content">
                                    <p>Yes. Our scalable recruitment model allows us to quickly deploy qualified healthcare professionals for urgent requirements, seasonal demand, or large-scale workforce expansion.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            <!--End Service Details Content -->
        </div>
    </div>
</section>
<!--End Service Details area -->
<?php
include_once("inc/footer.php");
?>
