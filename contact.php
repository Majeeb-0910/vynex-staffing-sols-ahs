<?php
$title = "Contact Vynex Staffing Solutions | Hire Talent Today";
$description = "Get in touch with Vynex Staffing Solutions for expert recruitment, RPO, and staffing support tailored to your industry and business goals.";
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
                        <h2>Contact</h2>
                    </div>
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li class="active">Contact</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End breadcrumb area-->

<!--Start Contact Info Style2 Area-->
<section class="contact-info-style2-area">
    <div class="container">
        <div class="row text-right-rtl">

            <div class="col-xl-6">
                <div class="contact-info-style2__image">
                    <div class="inner">
                        <img src="assets/images/resources/vynex-staffing-solutions-contact-us-banner.jpg" alt="">
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="contact-info-style1__content">
                    <div class="sec-title">
                        <div class="icon">
                            <span class="icon-heartbeat"></span>
                        </div>
                        <div class="sub-title">
                            <h3>Let’s Connect Today</h3>
                        </div>
                        <h2>Start Hiring Smarter</h2>
                    </div>
                    <div class="inner-content">
                        <div class="text">
                            <p>
                                The right talent drives business success. Vynex Staffing Solutions helps you hire skilled professionals quickly through smart, efficient recruitment solutions.
                            </p>
                        </div>
                        <h3>Contact Details</h3>
                        <p>11801 PIERCE ST SUITE 200, <br>
                            RIVERSIDE, CA 92505 USA</p>
                        <h2>
                            <a href="tel:123456789">+91 8978 989 170</a>
                        </h2>
                        <h4><a href="mailto:yourmail@email.com">needhelp@company.com</a></h4>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Contact Info Style2 Area-->

<!--Start Main Contact Form Area-->
<section class="main-contact-form-area">
    <div class="container">
        <div class="sec-title text-center">
            <div class="icon">
                <span class="icon-heartbeat"></span>
            </div>
            <div class="sub-title">
                <h3>Send us Message</h3>
            </div>
            <h2>Write us Anytime</h2>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="contact-form">
                    <form id="contact-form" name="contact_form" class="default-form2"
                        action="assets/inc/sendmail.php" method="post">

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <div class="input-box">
                                        <input type="text" name="form_name" id="formName"
                                            placeholder="Full Name" required="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <div class="input-box">
                                        <input type="email" name="form_email" id="formEmail"
                                            placeholder="Email Address" required="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <div class="input-box">
                                        <input type="text" name="form_phone" value="" id="formPhone"
                                            placeholder="Phone">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <div class="input-box">
                                        <input type="text" name="form_subject" value="" id="formSubject"
                                            placeholder="Subject">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-12">
                                <div class="form-group">
                                    <div class="input-box">
                                        <textarea name="form_message" id="formMessage"
                                            placeholder="Write a Message" required=""></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-12 text-center">
                                <div class="button-box">
                                    <input id="form_botcheck" name="form_botcheck" class="form-control"
                                        type="hidden" value="">
                                    <button class="btn-one" type="submit" data-loading-text="Please wait...">
                                        <span class="txt">
                                            send a message
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
<!--End Main Contact Form Area-->
<!--Start Google Map Style2 Area-->
<section class="google-map-area">
    <div class="auto-container">
        <div class="contact-page-map-outer pb-0 mb-0">
            <!--Map Canvas-->
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3311.5360767543443!2d-117.49617378864377!3d33.901600025557855!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80dcb772d9ae2953%3A0x20bb8273ceec4cce!2s11801%20Pierce%20St%20Suite%20200%2C%20Riverside%2C%20CA%2092505%2C%20USA!5e0!3m2!1sen!2sin!4v1770793001904!5m2!1sen!2sin" width="100%" height="550" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
<!--End Google Map Style2 Area-->
<?php
include_once("inc/footer.php");
?>
