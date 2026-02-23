<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>

<style>
    .table {--bs-table-bg: transparent;}
</style>

<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Book Appointment</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner book-appointment-div" >
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/book-appointment-icn-hover.svg" alt="">
                                        New Patients
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/healow-icn-hover.svg" alt="">
                                    Healow Calendar
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/insurances-icn-hover.svg" alt="">
                                    Insurances We Accept
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/cancellation-icn-hover.svg" alt="">
                                    Cancellation Policy
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/expect-icn-hover.svg" alt="">
                                    What To Expect
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/link-icn-hover.svg" alt="">
                                    Pacs Link
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/forms-icn-hover.svg" alt="">
                                    Patient Forms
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
                            <card class="col-lg-3">
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/book-appointment-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/book-appointment-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>New Patients </h2>
                                            <p>New to spine care? We're here to guide your path to recovery...</p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/healow-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/healow-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Healow Calendar</h2>
                                            <p>Seamlessly integrate with your electronic health records.. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/insurances-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/insurances-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Insurances We Accept</h2>
                                            <p> We accept a comprehensive list of insurance providers.. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/cancellation-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/cancellation-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Cancellation Policy</h2>
                                            <p>At S3 Spine Center, we understand that circumstances may.. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/expect-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/expect-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>What To Expect</h2>
                                            <p>Experience personalized spine care, comprehensive assessments ..</p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/link-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/link-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Pacs Link</h2>
                                            <p>Picture Archiving And Communication System (PACS).. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/forms-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/forms-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Patient Forms</h2>
                                            <p>Download and complete essential patient forms for a smooth, efficient ..</p>
                                            <span class="btn">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <!--- New Patient Section : Start --->
                            <section>
                                <div class="doctor-box mt-5">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-6 col-12 mx-auto">
                                                <div class="form-div-two text-img-box p-4">
                                                    <form class="about-contact-form" method="POST" id="about-contact-form" action="">
                                                        <div class="row othSec">
                                                            <div class="col-lg-6 col-12 mb-2">
                                                                <div class="form-group">
                                                                    <label>First Name <span class="text-danger">*</span></label>
                                                                    <input type="text" class="form-control" placeholder="First Name" name="fname" data-type="string" data-label="First Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-12 mb-2">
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

                                                            <div class="col-lg-12  mb-2 mt-3">
                                                                <div class="form-group">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" id="gridCheck" name="agree" checked>
                                                                        <label class="form-check-label" for="gridCheck">
                                                                            I agree to the privacy policy and authorize S3 Spine Center to contact me regarding my inquiry
                                                                        </label>
                                                                    </div>
                                                                    <input type="hidden" name="" data-type="checkbox" data-errormsg="Please Agree" data-name="agree">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-12 mb-0">
                                                                <div class="mb-0">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" id="optCheck" name="optagree" checked>
                                                                        <label class="form-check-label" for="optCheck">
                                                                            I consent to receive SMS messages from SPINE Center for appointment confirmations, reminders, and other healthcare-related information.
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-12 mb-2">
                                                                <div class="mb-2">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" id="subCheck" name="subagree">
                                                                        <label class="form-check-label" for="subCheck">
                                                                            Subscribe to newsletter.
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3  mb-2 mt-3">
                                                                <div class=" d-flex justify-content-end align-items-center">
                                                                    <input type="hidden" id="contactrecaptchaToken" name="contact_recaptcha_token">
                                                                    <button class="rounded-btn sendOtp" type="button" data-form="about-contact-form">Submit</button>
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
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- New Patient Section : End --->
                            <!--- Healo Calendar Section : Start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 mt-5">
                                                <div class="text-img-box p-4">
                                                    <h2>Healow Calendar</h2>
                                                    <p>Seamlessly integrate with your electronic health records to provide context for your appointments.</p>
                                                    <a href="https://healow.com/apps/practice/spine-center-28686?v=1" target="_blank" class="rounded-btn"> Healow calendar <i class="bi bi-arrow-right-short"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Healo Calendar Section : End --->
                            <!--- Insurance We Accept Section : Start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <div class="col-lg-12 col-12">
                                                <div class="">
                                                    <div class="text">
                                                        <h2>Insurance We Accept</h2>
                                                        <p class="mb-5">We accept a comprehensive list of insurance providers, including major national plan sand regional insurers</p>
                                                        
                                                        <?php
                                                        $getInsurance = $db->get('contents', array('type'=>'insurance', '#all'=>1, '#srt'=>'srt asc'), 'title, image, id'); 
                                                        if(!empty($getInsurance->data)){
                                                            $insQuery = 'SELECT `title`, `pcp_referral` FROM `insurance_we_accept` WHERE `insurid` = :insurid';
                                                            $insStmt = $pdo->prepare($insQuery);
                                                            ?>

                                                            <div class="accordion mb-5" id="accordionExample">
                                                                <?php
                                                                foreach($getInsurance->data as $i=>$ins){
                                                                    $insStmt->execute([':insurid' => $ins->id]);
                                                                    $insurData = $insStmt->fetchAll(PDO::FETCH_OBJ);
                                                                    ?>
                                                                    <div class="accordion-item">
                                                                        <h2 class="accordion-header">
                                                                            <button class="accordion-button d-flex align-items-center <?php echo $i != 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $i ?>" aria-expanded="true" aria-controls="collapse<?php echo $i ?>">
                                                                                <img src="uploads/insurance/<?php echo $ins->image ?>" alt="<?php echo $ins->title ?>" class="me-3" style="height: 40px; width: auto; object-fit: cover;">
                                                                                <span class="text-truncate"><?php echo $ins->title ?></span>
                                                                            </button>
                                                                        </h2>
                                                                        <div id="collapse<?php echo $i?>" class="accordion-collapse collapse <?php echo $i==0?'show':''?>" data-bs-parent="#accordionExample">
                                                                            <div class="accordion-body">
                                                                                <div class="pt-5">
                                                                                    <?php
                                                                                    if(!empty($insurData)){
                                                                                        ?>
                                                                                        <table class="table table-bordered table-light" style="background-color: transparent;">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>Insurance</th>
                                                                                                    <th>PCP Referral Required</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <?php
                                                                                                foreach($insurData as $dta){
                                                                                                    ?>
                                                                                                    <tr>
                                                                                                        <td><?php echo $dta->title?></td>
                                                                                                        <td><?php echo $dta->pcp_referral!=''?$dta->pcp_referral:'-'?></td>
                                                                                                    </tr>
                                                                                                    <?php
                                                                                                }
                                                                                                ?>
                                                                                            </tbody>
                                                                                        </table>
                                                                                        <?php
                                                                                    }
                                                                                    ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                            <?php
                                                        }else{
                                                            ?>
                                                            <p>Nothing to show here.....</p>
                                                            <?php
                                                        }
                                                        ?>
                                                        
                                                        <p>Financial guidance-For those whose insurance plans are not accepted, we provide information on alternative financial assistance and payment options.</p>
                                                        <p>For Cash Pay Please go to our payment portal</p>
                                                    </div>
                                                </div>
											</div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Insurance We Accept Section : End --->
                            <!--- Cancellation Policy Section : Start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <div class="col-lg-12 col-12 ">
                                                <div class="text-img-box">
                                                    <div class="text">
                                                        <h2>Cancellation Policy</h2>
                                                        <p>At S3 Spine Center, we understand that circumstances may arise that require you to reschedule or cancer your appointment. To ensure effective management of our schedules and to accommodate the needs of all our patients, we kindly request that you provide us with at least 24hours’noticefor any cancellation. Appointments canceled with less than 24 hours’ notice may subject to a cancellation fee. To cancel or reschedule your appointment, please contact our office directly at the provided details. We appreciate your cooperation and understanding, helping us to better serve all our patients’ needs.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Cancellation Policy Section : End --->
                            <!--- What To Expect Section  : Start --->
                            <section>
                                <div class="text-img-box">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 col-12">
                                                <div class="text">
                                                    <h2>What To Expect</h2>
                                                    <div>
                                                        <ul>
                                                            <li>If you are coming to the clinic for the first time you will be seen by Dr. Bhandarkar only.</li>
                                                            <li>During the first visit please bring your ID card and health insurance card. These can be emailed at <a href="mailto:dr.amit@onlinespinecare.com" target="_blank">dr.amit@onlinespinecare.com</a> prior to visit.</li>
                                                            <li>You will be required to sign HIPPA, Notice of Private Practice, Consent to treat form and other relevant forms.</li>
                                                            <li>Please bring your X-ray films, or MRI in CD. MRI reports are not required. However, CD or MRI films are mandatory to review previous spinal conditions.</li>
                                                            <li>After consultation your medical record will be sent to your primary care provider.</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- What To Expect Section : End --->
                            <!--- PACS Section : Start --->
                            <section>
                                <div class="text-img-box">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <div class="col-lg-12 col-12">
                                                <div class="text">
                                                    <h2> Picture Archiving and Communication System (PACS)</h2>

                                                    <h4>Access to imaging</h4>
                                                    <p>Securely view your medical images such as X-rays, MRI, CT scan, investigation reports etc. directly from PACS.</p>

                                                    <h4>24/7 Availability</h4>
                                                    <p>Access your imaging records anytime, from anywhere providing flexibility and convenience</p>

                                                    <h4>Enhanced communication</h4>
                                                    <p>Easy to share images with healthcare providers facilitating better coordination and consultation.</p>

                                                    <h4>Secure and Confidential</h4>
                                                    <p>All medical images are stored and accessed with highest level
                                                        of security to protect patient privacy.</p>

                                                    <a href="https://blume.omegaai.com/" target="_blank" class="rounded-btn">Pacs service <i class="bi bi-arrow-right-short"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- PACS Section : End --->
                            <!--- Patient Forms Section : Start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row mt-5">
                                            <div class="col-lg-12 col-12 ">
                                                <div class="text-img-box Patient-ul-li">
                                                    <div class="px-2 px-lg-4 py-3">
                                                        <h2>Patient Forms</h2>
                                                        <?php
                                                    $getPatForms = $db->get('patient_forms', array('#all'=>1, '#srt'=>'id asc'));
                                                    if(!empty($getPatForms->data)){
                                                        ?>
                                                        <div class="download-wrp">
                                                            <?php
                                                            foreach($getPatForms->data as $pat){
                                                                ?>
                                                                <a href="<?php echo $pat->file!=''?'uploads/patient-form/'.$pat->file:'javascript:;'?>" target="_blank"> <i class="bi bi-download me-1"></i> <?php echo $pat->title?></a>
                                                                <?php
                                                            }
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <p>This page is under construction. Please check later.</p>
                                                        <?php
                                                    }
                                                    ?>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Patient Forms Section : End --->
                            <!--- Privacy and Legal Section : Start --->
                            <section>
                                <div class="text-img-box">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <div class="col-md-8 col-12">
                                                <div class="text">
                                                    <h2>Privacy and Legal</h2>
                                                    <p>At SPINE center, we are committed to protecting your privacy and ensuring your personal information is handled securely and confidentially. Our privacy and legal policies comply with relevant regulations to safeguard your data and maintain the highest standards of ethical and legal practices.</p>
                                                    <a href="privacy-and-legal/" class="rounded-btn">Read More <i class="bi bi-arrow-right-short"></i> </a>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12 p-0">
                                                <div class="img">
                                                    <img src="<?php echo $assetUrl?>images/inner-pages/about/privacy.jpg" alt="">
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Privacy and Legal Section : End --->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    timePicker('timePickerMain');
</script>

<?php 
$account->addfooterjs('book-appointment', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js', $assetUrl.'js/about.js', $assetUrl.'js/timer.js'));
?>