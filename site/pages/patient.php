<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';
?>
<!--OwlCarousel-->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css'>
<!--OwlCarousel-->
<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Patients</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner patients-div">
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/finances-1-hover.svg" alt="">
                                    Finance
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/appointment-icn.svg" alt="">
                                    Appointment
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/patients-education-hover.svg" alt="">
                                    Patient Education
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/research-icn.svg" alt="">
                                    Research
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/testimonial-icn.svg" alt="">
                                    Patient Testimonial
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/virtual-icn.svg" alt="">
                                    Second Opinion
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/donation-icn.svg" alt="">
                                    Self Pay Option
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
                                                    <img src="<?php echo $assetUrl?>images/icns/finances-1.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/finances-1-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Finances</h2>
                                            <p>Pay your bill online through our secure payment.. </p>
                                            <span class="btn" id="finance">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/appointment-icn-hover.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/appointment-icn.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Make  An Appointment</h2>
                                            <p>Easily schedule your visit by contacting via phone or email..</p>
                                            <span class="btn" id="appointment">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/patients-education.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/patients-education-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Patient Education</h2>
                                            <p>Access valuable information on spine health and treatments..</p>
                                            <span class="btn" id="education">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/research-icn-hover.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/research-icn.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Research</h2>
                                            <p>We advance spine care through ongoing studies and trials..</p>
                                            <span class="btn" id="research">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/testimonial-icn-hover.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/testimonial-icn.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Patient Testimonial</h2>
                                            <p>Read success stories from our satisfied patients..</p>
                                            <span class="btn" id="testimonial">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/virtual-icn-hover.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/virtual-icn.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Virtual Second Opinion</h2>
                                            <p>Obtain a second opinion through secure virtual consultations..</p>
                                            <span class="btn" id="virtual">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/donation-icn-hover.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/donation-icn.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Self Pay Option</h2>
                                            <p>Discounted pricing for patients paying without insurance coverage..</p>
                                            <span class="btn" id="selfpay">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <!--- Finances Section : Start -->
                            <section>
                                <div class="doctor-box mt-5">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="text-img-box p-4">
                                                    <h2>Pay your bill</h2>

                                                    <h5 class="orange-clr">Online Payment</h5>
                                                    <p>Pay your bill online through our secure payment portal</p>
                                                    <p>
                                                        At Spine Center, we prioritize your convenience and security with our streamlined online payment system. This secure platform allows you to settle bills from your medical visits quickly and safely, directly through our website. To make a payment, simply log in to your patient portal, navigate to the "Billing" section, and follow the prompts to enter your payment details. Our system supports various payment methods, including major credit cards and bank transfers, ensuring flexibility for your payment preferences. We use the latest encryption technology to protect your financial information and ensure your privacy. If you have any questions about your bill or need assistance with the payment process, our dedicated billing support team is available to provide you with the necessary help and guidance.
                                                    </p>

                                                    <h5 class="orange-clr">Mail payment</h5>
                                                    <p>Send your cheque or money order to our billing address.</p>

                                                    <h5 class="orange-clr">In person payment</h5>
                                                    <p>Make payment in cash, cheque, or credit/debit card during our office hours.</p>

                                                    <h5 class="orange-clr">Automated Phone Payment</h5>
                                                    <p>Call our automated phone line to pay your bill using creditor debit card at any time.</p>

                                                    <h5 class="orange-clr">Payment Plans</h5>
                                                    <p>Contact our billing department to discuss flexible payment plan optionstailored to your financial needs.</p>

                                                    <h3 class="mt-4">Cash Payment</h3>

                                                    <h5 class="orange-clr">Accepted locations</h5>
                                                    <p> Cash payments can be made directly at our billing office or any ofour reception desks during regular business hours</p>

                                                    <h5 class="orange-clr">Payment plans</h5>
                                                    <p>If needed, please inquire about setting up a payment plan beforemaking a cash payment.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Finances Section : End -->
                            <!--- Make An Appointment Section : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="">
                                            <h2>Make An Appointment</h2>
                                            <div class="row h-100 d-flex justify-content-center align-items-center mt-5">
                                                <div class="col-lg-3">
                                                    <a href="book-appointment/" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/patient-icn-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/patient-icn-1-hover.svg"></i>
                                                        <h4> New Patients</h4>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3">
                                                    <a href="javascript:;" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/established-pa.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/established-pa-hover.svg"></i>
                                                        <h4> Established Patients</h4>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Make An Appointment Section : End -->
                            <!--- Patient Education : Start -->
                            <section>
                                <div class="patient-div">
                                    <div class="container">
                                        <div class="">
                                            <h2>Patient Education</h2>
                                            <div class=" row h-100 d-flex justify-content-start align-items-center mt-5 flex-wrap">
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=spinal-conditions" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/spinal-01.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/spinal-1-hover.svg"></i>
                                                        <h4>Spinal Conditions</h4>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=surgeries" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/surgeries-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/surgeries-1-hover.svg"></i>
                                                        <h4>Surgery Handbook</h4>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=faq" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/faq-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/faq-1-hover.svg"></i>
                                                        <h4>FAQ</h4>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=blogs" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/blog-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/blog-1-hover.svg"></i>
                                                        <h4>Blogs</h4>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=pain-procedure" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/pain-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/pain-1-hover.svg"></i>
                                                        <h4>Pain Management Guide</h4>
                                                    </a>
                                                </div>
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=nonsurgical-treatments" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/nonsur-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/nonsur-1-hover.svg"></i>
                                                        <h4>Braces We Recommend</h4>
                                                    </a>
                                                </div>
                                               
                                                
                                                <div class="col-lg-3">
                                                    <a href="patient-education/?tab=physical-therapy" class="box-btn">
                                                        <i class="icn"><img src="<?php echo $assetUrl?>images/icns/physical-1.svg"></i>
                                                        <i class="icn-hover"><img src="<?php echo $assetUrl?>images/icns/physical-1-hover.svg"></i>
                                                        <h4>Injection Handbook</h4>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Patient Education : End -->
                            <!--- Research : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row ">
                                            <h2>Research</h2>
                                            <p>This page is under construction. Please check back later</p>   
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Research : End -->
                            <!--- Patient Testimonial : Start -->
                            <section class="testimonials-sec">
                                <div class="container">
                                    <div class="row text-center">
                                        <h2 class="mb-5">Patient Testimonial</h2>
                                        <?php
                                        $getTestimonial = $db->get('testimonial', array('type'=>'patient', '#all'=>1, '#srt'=>'id desc', '#limit'=>3), 'name, description');
                                        if(!empty($getTestimonial->data)){
                                            foreach($getTestimonial->data as $testi){
                                                ?>
                                                <div class="col-lg-4 mt-3">
                                                    <div class="testi-box">
                                                        <div class="round"><i class="fa fa-quote-right"></i></div>
                                                        <P class="mt-3"><?php echo $testi->description?></p>
                                                        <div class="profile">
                          
                                                        <div class="information d-flex justify-content-center align-items-center">
                                                            <div class="google me-2"><img src="<?php echo $assetUrl?>images/google-icn.png" class="img-fluid"></div>
                                                            <div class="stars">
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                            </div>
                                                          
                                                        </div>
                                                        </div>
                                                        <h5><?php echo $testi->name?></h5>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <div class="mt-0">
                                                <a href="testimonial/?tab=patient" class="rounded-btn">View More <i class="bi bi-arrow-right-short"></i></a>
                                            </div>
                                            <?php
                                        }else{
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
                            <!--- Patient Testimonial : Start -->
                            <!--- Virtual Second Opinion : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row ">
                                            <h2>Virtual Second Opinion</h2>
                                            <p>This page is under construction. Please check back later</p> 
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Virtual Second Opinion : Start -->
                            <!--- Self Pay Option : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row ">
                                            <h2>Self Pay Option</h2>
                                            <p>Discounted pricing for patients paying without insurance coverage.</p>
                                            <?php 
                                            $getData = $db->get('selfpay_items', array('#all'=>1));
                                            ?> 
                                            <table class="table w-100 w-md-80">
                                                <tr class="border">
                                                    <th>Procedure</th>
                                                    <th>Price</th>
                                                </tr>
                                                <?php
                                                foreach($getData->data as $it){
                                                    ?>
                                                    <tr class="border">
                                                        <td><?php echo $it->title?></td>
                                                        <td><?php echo $it->amount!=''?'$'.$site->money($it->amount):''?></td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>  
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Self Pay Option : End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var activeTab = '<?php echo $activeTab?>';
</script>

<?php 
$account->addfooterjs('patient', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js'));
?> 