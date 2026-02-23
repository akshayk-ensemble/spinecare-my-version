<?php
$assetUrl = $site->domain.'assests/site/';
$options = $db->options(array("fb", "instagram", "twitter",  "linkedin", "analytics", "title", "address1", "address2", "discphone", "spinephone", "email", "headscript", "bodyscript", "footerscript", "location", "whatsapp", "fax", "msgphone"));

$countryCode = $account->getCountryCode();
if(isset($_GET['gclid'])){
    $_SESSION['gclid'] = $site->esc($_GET['gclid']);
}
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <!-- ========== Meta Tags ========== -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <base href="<?php echo $site->domain; ?>" />
        <!-- ========== Page Title ========== -->
        <title><?php echo $route->title?></title>
        <meta name="description" content="<?php echo $route->description?>" />
        <meta name="keywords" content="<?php echo $route->keywords?>" />
        <meta property="og:url" content="<?php echo $site->domain?>" />
        <meta name="author" content="Dr. Amit Bhandarkar, MD">
        <meta property="og:type" content="website" />
        <?php
        if($route->page == 'home'){
            ?>
            <meta property="og:title" content="Expert Spine & Pain Care | Online Spine Care" />
            <meta property="og:description" content="Specialized spine care services including endoscopic spine surgery, minimally invasive techniques, and pain management." />
            <?php
        }else{
            ?>
            <meta property="og:title" content="<?php echo $route->title?>" />
            <meta property="og:description" content="<?php echo $route->description?>" />
            <?php
        }
        ?>
        <meta property="og:image" content="<?php echo $route->image!=''?$site->domain.$route->image:$site->domain.'assests/images/logo.png'?>" />

        <!-- ========== Favicon Icon ========== -->
        <link rel="icon" type="image/png" href="assests/images/favicon.png">

        <!-- ========== Start Stylesheet ========== -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="<?php echo $assetUrl?>css/style.css?v=0.008">
        <link rel="stylesheet" href="<?php echo $assetUrl?>css/responsive.css?v=1.001">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.0.7/css/swiper.min.css'>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css'>
        <!-- ========== End Stylesheet ========== -->
        
        <script src="https://www.google.com/recaptcha/api.js?render=<?php echo RecaptchaSiteKey?>"></script>
        
        <?php echo $route->canonical!=''?'<link rel="canonical" href="'.$route->canonical.'" />':'';?>
        <?php echo isset($options->analytics)?$options->analytics:''?>
        <?php echo isset($options->headscript)?$options->headscript:''?>

        <?php
        //Share with Social Media Plugin Script : Start
        if($route->file == 'blog-detail'){
            ?>
            <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=67c69d9b86189a0019fafb56&product=inline-share-buttons&source=platform" async="async"></script>
            <?php
        }
        //Share with Social Media Plugin Script : End
        ?>

    </head>

    <body class="<?php echo $route->page!='home'?'inner-page':'home-Page'?>">
        <?php echo isset($options->bodyscript)?$options->bodyscript:''?>

        <!-- Address Header : Start -->
        <?php 
        if($options->address1!=''){
            ?>
            <section class="top-adrs">
                <div class="container">
                    <div class="row">
                        <p>
                            <i class="me-2"><img src="<?php echo $assetUrl?>images/icns/adrs-icn.svg"></i>
                            <?php echo $options->address1?>
                        </p>
                    </div>
                </div>
            </section>
            <?php
        }
        ?>
        <!-- Address Header : End -->

        <!-- Inner Pages : Start -->
        <?php 
        $file = 'pages/'.$route->file.'.php'; 
        $file = file_exists('site/'.$file)?$file:'404.php';
        require_once( $file); 
        ?>
        <!-- Inner Pages : End -->

        <!-- Start Footer ============================================= -->
        <section class="ftr-form-sec">
            <div class="container">
                <div class="row h-100 d-flex justify-content-center align-items-center">
                    <div class="form-div">
                        <form id="main-form" method="POST" action="" style="position: relative;">
                            <div class="row othSec">
                                <h3>GET IN TOUCH</h3>
                                <div class="col-lg-12">
                                    <div class="mb-2">
                                        <label class="form-label">Your Name <span>*</span></label>
                                        <input type="text" class="form-control" placeholder="Full name here" name="name" data-type="string" data-label="Full Name">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-2">
                                        <label class="form-label">Country Code <span>*</span></label>
                                        <select name="cntry_code" class="form-control cntryCode" data-type="string" data-label="Country Code">
                                            <option value="">Choose</option>
                                            <?php
                                            foreach($countryCode as $cntry){
                                                ?>
                                                <option value="<?php echo $cntry['shortcode']?>" <?php echo $cntry['shortcode'] == 'US'?'selected':''?>><?php echo $cntry['name']?> (<?php echo $cntry['code']?>)</option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-2">
                                        <label class="form-label">Phone <span>*</span></label>
                                        <input type="text" class="form-control validate-phone phNum" placeholder="Add Phone Number" name="phone" data-type="number" data-label="Phone">
                                        <span class="text-light">A verification code will be sent to this phone number.</span>
                                        <span class="error-message" style="color: red; display: none;">Phone number must be of 10 digits.</span>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-2">
                                        <label class="form-label">Email <span>*</span></label>
                                        <input type="text" class="form-control" placeholder="Add email" name="email" data-type="email" data-label="Email">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-2">
                                        <label class="form-label">Comments / Questions</label>
                                        <textarea class="form-control" rows="3" name="comments"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-1 mt-3">
                                    <div class="mb-0">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="gridCheck" name="agree" checked>
                                            <label class="form-label" for="gridCheck">
                                                I agree to the <a href="privacy-and-legal/" target="_blank" style="color:#FF7537;">privacy policy</a> and authorize S3 Spine Center to contact me regarding my inquiry
                                            </label>
                                        </div>
                                        <input type="hidden" name="" data-type="checkbox" data-errormsg="Please Agree" data-name="agree">
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-1">
                                    <div class="mb-0">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="optCheck" name="optagree" checked>
                                            <label class="form-label" for="optCheck">
                                                I consent to receive SMS messages from SPINE Center for appointment confirmations, reminders, and other healthcare-related information.
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-1">
                                    <div class="mb-0">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="subCheck" name="subagree">
                                            <label class="form-label" for="subCheck">
                                                Subscribe to newsletter.
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="mainrecaptchaToken" name="main_recaptcha_token">
                                <div class="h-100 d-flex justify-content-center align-items-center mb-3">
                                    <button class="submit-btn-sml mt-4 sendOtp" data-form="main-form" type="button">Send Message</button>
                                </div>
                            </div>
                            <div class="row otpSec" style="display:none">
                                <div class="col-lg-12">
                                    <div class="mb-2">
                                        <label class="form-label">Enter verification code  <span>*</span></label>
                                        <input type="text" class="form-control otp-input" disabled placeholder="Enter verification code" name="otp" data-type="string" data-label="OTP">
                                        <p class="mt-1 text-light">Didn't receive verification code ? <a href="javascript:;" class="sendOtp">Resend</a></p>
                                    </div>
                                </div>
                                <div class="h-100 d-flex justify-content-center align-items-center">
                                    <button class="submit-btn-sml mt-4 submitBtn" type="submit">Submit</button>
                                </div>
                            </div>
                            <div class="col-lg-12 text-center enquiry-message mt-3"></div>
                            <p class="timing mt-3 mt-lg-4 ">Call Timing: Mon to Fri-8 am to 4pm</p>
                            <div class="enquiry-loader" style="position:absolute;margin-top:25px;display:none;width: 100%;height: 100%;top: 0;">
                                <div class="spinner-border" role="status" style="width: 200px;height: 200px;float: left;margin: 30% 0px 0px 35%;color:#fff">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <footer class="ftr-sec">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="social-media">
                            <ul>
                                <?php
                                if($options->fb!=''){
                                    ?>
                                    <li>
                                        <a href="<?php echo $options->fb?>" target="_blank"><i><img src="<?php echo $assetUrl?>images/icns/fb.png"></i></a>
                                    </li>
                                    <?php
                                }
                                if($options->instagram!=''){
                                    ?>
                                    <li>
                                        <a href="<?php echo $options->instagram?>" target="_blank"><i><img src="<?php echo $assetUrl?>images/icns/insta.png"></i></a>
                                    </li>
                                    <?php
                                }
                                if($options->twitter!=''){
                                    ?>
                                    <li>
                                        <a href="<?php echo $options->twitter?>"  target="_blank" ><i><img src="<?php echo $assetUrl?>images/icns/twiter.png"></i></a>
                                    </li>
                                    <?php
                                }
                                if($options->linkedin!=''){
                                    ?>
                                    <li>
                                        <a href="<?php echo $options->linkedin?>" target="_blank"><i><img src="<?php echo $assetUrl?>images/icns/linked-in.png"></i></a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                        <?php
                        if($options->email!='' || $options->fax!=''){
                            ?>
                            <div class="e-mail">
                                <?php
                                if($options->email!=''){
                                    ?>
                                    <a href="mailto:<?php echo $options->email?>" target="_blank"><i class="me-2"><img src="<?php echo $assetUrl?>images/icns/mail.png"></i><?php echo $options->email?></a>
                                    <?php
                                }
                                if($options->fax!=''){
                                    ?>
                                    <a href="fax: <?php echo $options->fax?>" target="_blank" class="mt-2 float-start"><i class="me-2"><img src="<?php echo $assetUrl?>images/icns/fax-icn.svg"></i>Fax: <?php echo $options->fax?></a>
                                    <?php
                                }
                                ?>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="col-lg-5 col-md-6 col-12">
                        <div class="logo-ftr h-100 d-flex justify-content-center align-items-center mt-4 mt-lg-0 mt-md-0">
                            <div>
                                <img src="assests/images/logo-ftr.png" class="img-fluid">
                            </div>
                            <div>
                                <h4>Dr. Amit Bhandarkar</h4>
                                <P class="q">M.D.</P>
                                <p class="d">Orthopedic Spine Surgeon</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-12 news-ltr">
                        <h4 class="mb-3">Newsletter</h4>
                        <form class="form-subscribe" id="form-subscribe" action="" method="POST">
                            <div class="input-group mb-2">
                                <input type="email" class="form-control input-lg" placeholder="Your Email Address" name="email" data-type="email" data-label="Email">
                                <span class="input-group-btn">
                                    <button class="btn btn-success btn-lg submitBtn" type="submit">Sign Up</button>
                                    <div class="subscribe-loader" style="position: absolute; margin-top:-40px; z-index: 999; margin-left: 25px; display:none;">
                                        <div class="spinner-border" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </span>
                            </div>
                            <div id="newsletterMsg"></div>
                        </form>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-12 col-md-12 col-12 copyright">
                        <a href="javascript:;">© Copyright . All Rights Reserved | Powered by Ensemble</a>
                    </div>
                    <!--<div class="col-lg-6 col-md-6 col-12 site-map h-100 d-flex justify-content-center justify-content-lg-end align-items-center">
                        <ul>
                            <li><a href="javascript:;">Site Map</a> </li>
                            <li><a href="javascript:;">Visitor #1121, Thank you for visiting!</a></li>
                        </ul>
                    </div>-->
                </div>
            </div>
        </footer>

        <a href="https://www.zocdoc.com/doctor/amit-bhandarkar-md-540455" target="_blank" class="float zocdoc">
            Zocdoc
        </a>

        <a href="javascript:;" class="float" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Make an Appointment
        </a>
        <!-- End Footer -->

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="text-light">Make an Appointment</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-div px-3">
                            <div class="button-div">
                                <a href="https://healow.com/apps/practice/spine-center-28686?v=1" target="_blank"><button class="submit-btn-sml w-100 mb-3" style="background-color:#59a0f1" type="button"> Book an appointment now online  </button></a>
                                <button class="submit-btn-sml w-100" id="fillOutForm" type="button"> Fill out the form and someone will contact you for booking </button>
                            </div>
                            <div class="enqDiv" style="display:none;">
                                <div class="text-end"><button class="submit-btn-sml" type="button" id="bckBtnfrm"> Back</button></div>
                                <form id="modal-form" method="POST" action="">
                                    <div class="row othSec">
                                        <div class="col-lg-6">
                                            <div class="mb-2">
                                                <label class="form-label">First Name <span>*</span></label>
                                                <input type="text" class="form-control" placeholder="First Name" name="fname" data-type="string" data-label="First Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-2">
                                                <label class="form-label">Last Name </label>
                                                <input type="text" class="form-control" placeholder="Last Name" name="lname">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-2">
                                                <label class="form-label">Country Code <span>*</span></label>
                                                <select name="cntry_code" class="form-control cntryCode" data-type="string" data-label="Country Code">
                                                    <option value="">Choose</option>
                                                    <?php
                                                    foreach($countryCode as $cntry){
                                                        ?>
                                                        <option value="<?php echo $cntry['shortcode']?>" <?php echo $cntry['shortcode'] == 'US'?'selected':''?>><?php echo $cntry['name']?> (<?php echo $cntry['code']?>)</option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-2">
                                                <label class="form-label">Phone (10 Digits) <span>*</span></label>
                                                <input type="text" class="form-control validate-phone phNum" placeholder="Phone Number" name="phone" data-type="number" data-label="Phone">
                                                <span>A verification code will be sent to this phone number.</span>
                                                <span class="error-message" style="color: red; display: none;">Phone number must be of 10 digits.</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-2">
                                                <label class="form-label">Email <span>*</span></label>
                                                <input type="text" class="form-control" placeholder="Email" name="email" data-type="email" data-label="Email">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-2">
                                                <label class="form-label">Inquiry Type <span>*</span></label>
                                                <select class="form-select" name="inq_type" id="modalInq" data-type="string" data-label="Inquiry Type">
                                                    <option value="">Choose</option>
                                                    <option value="General Question">General Question</option>
                                                    <option value="Billing">Billing</option>
                                                    <option value="Appointment Scheduling">Appointment Scheduling</option>
                                                    <option value="Medical Records">Medical Records</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="modalappDetails" style="display:none;" class="mb-2">
                                            <div class="col-lg-12 mb-2">
                                                <div class="md-2">
                                                    <label class="form-label">Appointment Details</label>
                                                    <input type="text" class="form-control" placeholder="Appointment Details" name="app_details">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="md-2">
                                                            <label class="form-label">Preferred Date</label>
                                                            <input type="date" class="form-control" placeholder="Preferred Date" name="pref_date">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="md-2">
                                                            <label class="form-label">Preferred Time</label>
                                                            <input type="text" class="form-control" placeholder="Preferred Time" id="timePickerMain" name="pref_time">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-2">
                                                <label class="form-label">Please enter your message or inquiry below</label>
                                                <textarea class="form-control" rows="3" name="message"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-1 mt-3">
                                            <div class="mb-0">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="gridCheck" name="agree" checked>
                                                    <label class="form-check-label" for="gridCheck">
                                                        I agree to the <a href="privacy-and-legal/" target="_blank" style="color:#FF7537;">privacy policy</a> and authorize S3 Spine Center to contact me regarding my inquiry
                                                    </label>
                                                </div>
                                                <input type="hidden" name="" data-type="checkbox" data-errormsg="Please Agree" data-name="agree">
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-1">
                                            <div class="mb-0">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="optCheck" name="optagree" checked>
                                                    <label class="form-check-label" for="optCheck">
                                                        I consent to receive SMS messages from SPINE Center for appointment confirmations, reminders, and other healthcare-related information.
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-1">
                                            <div class="mb-0">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="subCheck" name="subagree">
                                                    <label class="form-check-label" for="subCheck">
                                                        Subscribe to newsletter.
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- A hidden field to store the reCAPTCHA token -->
                                        <input type="hidden" id="modalrecaptchaToken" name="modal_recaptcha_token">
                                        <div class="h-100 d-flex justify-content-center align-items-center">
                                            <button class="submit-btn-sml mt-4 sendOtp" type="button" data-form="modal-form">Send Message</button>
                                        </div>
                                    </div>
                                    <div class="row otpSec" style="display:none">
                                        <div class="col-lg-12">
                                            <div class="mb-2">
                                                <label class="form-label">Enter Verification code  <span>*</span></label>
                                                <input type="text" class="form-control otp-input" disabled placeholder="Enter verification code" name="otp" data-type="string" data-label="OTP">
                                                <p class="mt-1">Didn't receive Verification code ? <a href="javascript:;" class="sendOtp">Resend</a></p>
                                            </div>
                                        </div>
                                        <div class="h-100 d-flex justify-content-center align-items-center">
                                            <button class="submit-btn-sml mt-4 submitBtn" type="submit">Submit</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 text-center enquiry-message mt-3"></div>
                                    <div class="enquiry-loader" style="position:absolute;margin-top:25px;display:none;width: 100%;height: 100%;top: 0;">
                                        <div class="spinner-border" role="status" style="width: 200px;height: 200px;float: left;margin: 20% 0px 0px 35%;">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll">
          <a href="#top" id="totop" class="to-top"><i class="bi bi-arrow-up"></i></a>
       </div>
       
        <script>
            var sitekey = '<?php echo RecaptchaSiteKey?>';
        </script>
        
        <!-- Scripts  ============================================= -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery.marquee@1.6.0/jquery.marquee.js"></script>
        <script src='https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.0.7/js/swiper.min.js'></script>
        <script src="assests/js/formchecker.js"></script>
        <script src='<?php echo $assetUrl?>js/news.js'></script>
        <script src='<?php echo $assetUrl?>js/slide.js'></script>
        <script src='<?php echo $assetUrl?>js/shrink.js'></script>

        <script src='<?php echo $assetUrl?>js/enquiry.js?v=0.004'></script>
        <script src='<?php echo $assetUrl?>js/main.js?v=0.002'></script>
        <?php
        if($route->page!='practice'){
            ?>
            <script src='<?php echo $assetUrl?>js/light-box.js'></script>
            <?php
        }else{
            ?>
            <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
            <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
            <?php
        }
        ?>
        <script src='<?php echo $assetUrl?>js/scrol-menu.js'></script>
       
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        <script>
            document.querySelector('.scroller').addEventListener('touchstart', function() {}, { passive: true });
        </script>

        <script>
            $(document).ready(function(){
                $(window).scroll(function () {
                    if($(this).scrollTop() >= 200) {
                        $('.to-top').fadeIn(500);
                    } else{
                        $('.to-top').fadeOut(500);
                    }
                });

                $(".to-top").click(function (event) {
                event.preventDefault();
                $('html, body').animate({scrollTop : 0}, 800);
                return false;
                });
                $('#fillOutForm').click(function(e){
                    $('.button-div').slideUp(function() {
                        $('.enqDiv').slideDown();
                    });
                });
                $('#bckBtnfrm').click(function(e){
                    $('.enqDiv').slideUp(function() {
                        $('.button-div').slideDown();
                    });
                });
            });
            // Enable all tooltips on the page
            var tooltipTriggerList = Array.from(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });

        </script>

        <?php 
        $footScript = $account->getfooterjs($route->page); 
        if(!empty($footScript)){
            foreach($footScript as $scr){
                ?> 
                <script src="<?php echo $scr?>"></script> 
                <?php 
            } 
        } 
        ?>

        <?php echo isset($options->footerscript)?$options->footerscript:''?>


     
    </body>
</html>