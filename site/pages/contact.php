<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';
?>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>

<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Contact Us</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner contact-div">
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/contact-icn-2-hover.svg" alt="">
                                    Contact Info
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/online-payment-icn-hover.svg" alt="">
                                    Online Payment Options
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/travel-lodging-icn-hover.svg" alt="">
                                    Travel And Lodging
                                </div>
                            </span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="container scroller" >
        <div class="row">
            <div class="">
                <div class="about-content">
                    <div id="about_content">
                        <section id="grid_wrapper" class="init">
                            <card >
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/contact-icn-2.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/contact-icn-2-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Contact Info</h2>
                                            <p>For inquiries or to schedule an appointment at SPINE center,..</p>
                                            <span class="btn">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/online-payment-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/online-payment-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Online Payment Options</h2>
                                            <p> At Spine Center, we prioritize your convenience and security.. </p>
                                            <span class="btn" id="online-payment">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/travel-lodging-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/travel-lodging-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Travel and Lodging</h2>
                                            <p>LAt S3 Spine Center, we understand that traveling for medical care .. </p>
                                            <span class="btn" id="travel-lodging">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <!--- Contact Section : Start --->
                            <section>
                                <div class="">
                                    <?php include("includes/contact-section.php")?>
                                </div>
                            </section>
                            <!--- Contact Section : End --->
                            <!--- Online Payment Options : start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 mt-4 mx-auto ">
                                                <div class="text-img-box px-4  py-4  h-100 d-flex justify-content-start align-items-center mt-3">
                                                    <div class="ms-2">
                                                        <h2>Online Payment Options </h2>
                                                        <p>At Spine Center, we prioritize your convenience and security with our streamlined online payment system. This secure platform allows you to settle bills from your medical visits quickly and safely, directly through our website. To make a payment, simply log in to your patient portal, navigate to the "Billing" section, and follow the prompts to enter your payment details. Our system supports various payment methods, including major credit cards and bank transfers, ensuring flexibility for your payment preferences. We use the latest encryption technology to protect your financial information and ensure your privacy. If you have any questions about your bill or need assistance with the payment process, our dedicated billing support team is available to provide you with the necessary help and guidance.</p>
                                                        <a href="javascript:;" class="rounded-btn">Online Payment <i class="bi bi-arrow-right-short"></i></a>
                                                    </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Online Payment Options : End --->
                            <!--- Travel And Lodging : start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 mt-4 mx-auto">
                                                <div class="text-img-box px-4  py-4  h-100 d-flex justify-content-start align-items-center mt-3">
                                                    <div class="ms-2">
                                                        <h2>Travel And Lodging</h2>
                                                        <p>At S3 Spine Center, we understand that traveling for medical care can be daunting task, which is why we aim to make your journey as comfortable and stress-free as possible. Our center is conveniently located near a variety of accommodations that cater to different preferences and budgets,  from cozy  bed and breakfast to full-service hotels. We have partnered with several local hotels to offer special rates to our patients and families, ensuring a restful stay during your treatment. For ease of travel, you can find reliable transportation options including taxis, ride-sharing services, and public transportation, all readily available to take you between your lodging, our center, and airport. Please visit our website or contact our patient concierge for detailed information on travel, accommodations, and any assistance you might need to plan your visit.</p>
                                                        <a href="javascript:;" class="rounded-btn">Travel And Lodging <i class="bi bi-arrow-right-short"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Travel And Lodging : end --->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var activeTab = '<?php echo $activeTab?>';
    timePicker('timePickerMain');
</script>

<?php 
$account->addfooterjs('contact', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js', $assetUrl.'js/about.js', $assetUrl.'js/timer.js'));
?>