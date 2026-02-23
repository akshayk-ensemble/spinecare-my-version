<div class="container">
    <div class="row mt-5">

        <div class="col-lg-6 ">
            <div class="text-img-box">
                <div class="px-4 px-lg-4 py-3">
                    <h2>Contact Us</h2>
                    <p>For inquiries or to schedule an appointment at SPINE center, please contact us via phone, email, or our online form. Our friendly staff  is ready to assist you with any questions and ensure you receive the exceptional spine care you deserve.</p>
                </div>
            </div>
        </div>

        <?php
        if($options->email!=''){
            ?>
            <div class="col-lg-3 ">
                <div class=" h-215 text-img-box px-4 h-100 d-flex justify-content-start align-items-start align-items-lg-center flex-column flex-lg-row flex-md-row">
                    <div class="me-0 me-lg-2">
                        <img src="<?php echo $assetUrl?>images/icns/email-icn.svg">
                    </div>
                    <div class="email ms-0">
                        <h4>Email Us</h4>
                        <a href="mailto:<?php echo $options->email?>" target="_blank"><?php echo $options->email?></a>
                        <div class="sent">
                            <a href="mailto:<?php echo $options->email?>">Send Email<i class="ms-2"><img src="<?php echo $assetUrl?>images/icns/right-arrow.svg"></i></a>
                        </div>
                    </div>   
                </div>
            </div>
            <?php
        }

        if($options->discphone!='' || $options->spinephone!=''){
            ?>
            <div class="col-lg-3 ">
                <div class="h-215 text-img-box px-4 h-100 d-flex justify-content-start align-items-start align-items-lg-center flex-column flex-lg-row flex-md-row">
                    <div class="me-0 me-lg-2">
                        <img src="<?php echo $assetUrl?>images/icns/phone-icn.svg">
                    </div>
                    <div class="email ms-0">
                        <h4>Phone</h4>

                        <?php echo $options->discphone!=''?'<a href="tel:+1'.$options->discphone.'" target="_blank">'.$options->discphone.' (DISC)</a><br/>':''?>

                        <?php echo $options->spinephone!=''?'<a href="tel:+1'.$options->spinephone.'" target="_blank">'.$options->spinephone.' (SPINE)</a><br/>':''?>

                        <?php echo $options->whatsapp!=''?'<a href="https://api.whatsapp.com/send?phone=+1'.$options->whatsapp.'&text=Hi, I would like to make an appointment."" target="_blank"> <i class="bi bi-whatsapp me-2"></i>'.$options->whatsapp.' (WHATSAPP)</a>':''?>

                        <div class="sent mt-2">
                            <a href="javascrpt:;">Call Us<i class="ms-2"><img src="<?php echo $assetUrl?>images/icns/right-arrow.svg"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>

        <!--- Contact Form Section : Start -->
        <div class="col-lg-6 mt-4">
            <div class="text-img-box p-4 contact-sec">
                <form class="about-contact-form" id="about-contact-form" method="POST" action="" style="position: relative;">
                    <div class="row othSec">
                        <div class="col-lg-6 mb-2">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="First Name" name="fname" data-type="string" data-label="First Name">
                            </div>
                        </div>
                        <div class="col-lg-6 mb-2">
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" class="form-control" name="lname" placeholder="Last Name">
                            </div>
                        </div>
                        <div class="col-lg-12 mb-2">
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" placeholder="Email" name="email" data-type="email" data-label="Email">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 mb-2">
                            <div class="form-group">
                                <label class="form-label">Country Code <span class="text-danger">*</span></label>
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
                        <div class="col-lg-6 col-12 mb-2">
                            <div class="form-group">
                                <label>Phone (10 Digits) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control validate-phone phNum"  placeholder="Phone" name="phone" data-type="number" data-label="Phone">
                                <span>A verification code will be sent to this phone number.</span>
                                <span class="error-message" style="color: red; display: none;">Phone number must be of 10 digits.</span>
                            </div>
                        </div>
                        <div class="col-lg-12 mb-2">
                            <label>Inquiry Type</label>
                            <select class="form-select" name="inq_type" id="contactInq" data-type="string" data-label="Inquiry Type">
                                <option value="">Choose</option>
                                <option value="General Question">General Question</option>
                                <option value="Billing">Billing</option>
                                <option value="Appointment Scheduling">Appointment Scheduling</option>
                                <option value="Medical Records">Medical Records</option>
                            </select>
                        </div>
                        <div id="contactappDetails" style="display:none;">
                            <div class="col-lg-12 mb-2">
                                <div class="form-group">
                                    <label>Appointment Details</label>
                                    <input type="text" class="form-control" placeholder="Appointment Details" name="app_details">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6  mb-2">
                                    <div class="form-group">
                                        <label>Preferred Time</label>
                                        <input type="text" class="time-bg" id="timePicker" name="pref_time">
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label>Preferred Date</label>
                                        <input type="date" class="form-control" placeholder="Preferred Date" name="pref_date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12  mb-2">
                            <div class="form-group">
                                <label>Please enter your message or inquiry below</label>
                                <textarea class="form-control" rows="3" name="message"></textarea>
                            </div>
                        </div>

                        <div class="col-lg-9  mb-0 mt-3">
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
                        <div class="col-lg-9 mb-0">
                            <div class="mb-0">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="optCheck" name="optagree" checked>
                                    <label class="form-check-label" for="optCheck">
                                        I consent to receive SMS messages from SPINE Center for appointment confirmations, reminders, and other healthcare-related information.
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9 mb-0">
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
                        <input type="hidden" id="contactrecaptchaToken" name="contact_recaptcha_token">
                        <div class="col-lg-3  mb-2 mt-3">
                            <div class=" d-flex justify-content-end align-items-center">
                                <button class="rounded-btn sendOtp" data-form="about-contact-form" type="button">Submit</button>
                            </div>
                        </div>
                    </div>
                    <div class="row otpSec" style="display:none">
                        <div class="col-lg-12">
                            <div class="mb-2">
                                <label class="form-label">Enter verification code  <span>*</span></label>
                                <input type="text" class="form-control otp-input" disabled placeholder="Enter verification code" name="otp" data-type="string" data-label="OTP">
                                <p class="mt-1">Didn't receive verification code ? <a href="javascript:;" class="sendOtp">Resend</a></p>
                            </div>
                        </div>
                        <div class="h-100 d-flex justify-content-center align-items-center">
                            <button class="submit-btn-sml mt-4 submitBtn" type="submit">Submit</button>
                        </div>
                    </div>
                    <div class="col-lg-12 text-center enquiry-message mt-3"></div>
                    <div class="enquiry-loader" style="position:absolute;margin-top:25px;display:none;width: 100%;height: 100%;top: 0;">
                        <div class="spinner-border" role="status" style="width: 200px;height: 200px;float: left;margin: 30% 0px 0px 35%;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!--- Contact Form Section : End -->

        <div class="col-lg-6 mt-4">
            <div class="row">

                <?php
                if($options->address1!='' || $options->address2!=''){
                    ?>
                    <div class="col-lg-12">
                        <div class="text-img-box px-2 px-lg-4 h-100 d-flex justify-content-between align-items-start align-items-lg-center py-3  flex-column flex-lg-row flex-md-row">
                            <div class="h-100 d-flex justify-content-start align-items-start align-items-lg-center px-2 px-lg-0">
                                <div class="top-one"><img src="<?php echo $assetUrl?>images/icns/location-icn-1.svg"></div>
                                <?php
                                if($options->address1!=''){
                                    ?>
                                    <div class="email ms-2">
                                        <h4>Our Location</h4>
                                        <a href="javascript:;" class="text-dark">
                                            <?php echo nl2br($options->address1)?>
                                        </a>
                                        <div class="sent mb-4 mb-lg-0 ">
                                            <a href="<?php echo $options->location!=''?$options->location:'javascript:;'?>" target="_blank">Get Directions <i><img src="<?php echo $assetUrl?>images/icns/right-arrow.svg"></i></a>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                            
                            <?php
                            if($options->address2!=''){
                                ?>
                                <div class="email h-100 d-flex  justify-content-start align-items-start align-items-lg-center px-2 px-lg-0">
                                <div class="me-2  top-two  "><img src="<?php echo $assetUrl?>images/icns/location-icn-1.svg"></div>
                                <div class="me-2 me-lg-0">
                                    <a href="javascript:;">
                                        <?php echo nl2br($options->address2)?>
                                    </a>
                                    <div class="sent">
                                            <a href="https://maps.app.goo.gl/W1F5Tbya7XJ3CxcV8" target="_blank">Get Directions <i><img src="<?php echo $assetUrl?>images/icns/right-arrow.svg"></i></a>
                                    </div>
                                </div>

                                </div>
                                <?php
                            }
                            ?>

                        </div>
                    </div>
                    <?php
                }
                ?>

                <?php
                if($route->page == 'about'){
                    ?>
                    <div class="col-lg-6 mt-4">
                        <div class="text-img-box px-2  py-3 h-215 h-100 d-flex justify-content-start align-items-center">
                            <div class="email ms-2">
                                <h4>Online Payment Options </h4>
                                <div class="sent">
                                    <a href="contact/?tab=online-payment">Explore <i><img src="<?php echo $assetUrl?>images/icns/right-arrow.svg"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-4">
                        <div class="text-img-box px-2  py-3  h-215 h-100 d-flex justify-content-start align-items-center">
                            <div class="email ms-2">
                                <h4>Travel and Lodging</h4>
                                <div class="sent">
                                    <a href="contact/?tab=travel-lodging">Explore <i><img src="<?php echo $assetUrl?>images/icns/right-arrow.svg"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>