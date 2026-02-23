<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';
?>
<!--OwlCarousel-->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css'>
<!--OwlCarousel-->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>

<!--- Header Section : Start -->
<section class="hero">
    <?php include("includes/header.php");?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>About Us</h1>
            </div>
        </div>
    </div>
</section>
<!--- Header Section : End -->

<section class="about-inner about-div">
    <!--- Tab Section : Start -->
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">

                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/physician-icn.png" alt="Our Physician">
                                    Our Physician
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/philosophy-icn.svg" alt="Philosophy">
                                    Philosophy
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/service-icn.svg" alt="Services">
                                    Services
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/staff-icn.svg" alt="Providers">
                                    Providers
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/partners-icn.png" alt="Partners">
                                    Partners
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/media-icn.svg" alt="Media">
                                    Media
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/cnt-icn.svg" alt=" Contact Us">
                                    Contact Us
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/pri-icn.svg" alt="Privacy & Legal">
                                    Privacy & Legal
                                </div>
                            </span>
                        </div>
                        <!--<div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/ourStaff.png" alt="staff">
                                    Staff
                                </div>
                            </span>
                        </div>-->

                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!--- Tab Section : End -->

    <div class="container scroller" >
        <div class="row">
            <div class="">
                <div class="about-content">

                    <!--- Card Menu Section : Start -->
                    <div id="about_content">
                        <section id="grid_wrapper" class="init">
                            <card class="col-lg-3">
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/physician-icn-hover.png">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/physician-icn.png">
                                                </span>
                                            </div>
                                            <h2>Our Physician</h2>
                                            <p>Dr. Amit Bhandarkar, an Orthopedic Spine Surgeon..</p>
                                            <span class="btn" id="physician">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/philanthropy-icn-hover.svg">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/philosophy-icn.svg">
                                                </span>
                                            </div>
                                            <h2>Philosophy</h2>
                                            <p>At S.P.I.N.E. center, we believe in combining advanced .. </p>
                                            <span class="btn" id="philosophy">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/service-icn-hover.svg">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/service-icn.svg">
                                                </span>
                                            </div>
                                            <h2>Services</h2>
                                            <p>Diagnosis, Same Day Spine Surgeries..  </p>
                                            <span class="btn" id="service">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/staff-icn-hover.svg">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/staff-icn.svg">
                                                </span>
                                            </div>
                                            <h2>Collaborating Providers</h2>
                                            <p>Our team at SPINE center is composed of highly .. </p>
                                            <span class="btn" id="staff">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/partners-icn-hover.png">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/partners-icn.png">
                                                </span>
                                            </div>
                                            <h2>Partners</h2>
                                            <p>Our partners at SPINE center include leading healthcare institutions..</p>
                                            <span class="btn" id="partner">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/media-icn-hover.svg">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/media-icn.svg">
                                                </span>
                                            </div>
                                            <h2>Media</h2>
                                            <p>Our media section at SPINE center offers the latest news, articles.. </p>
                                            <span class="btn" id="media">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/contact-icn-hover.svg">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/contact-icn.svg">
                                                </span>
                                            </div>
                                            <h2>Contact Us</h2>
                                            <p>For inquiries or to schedule an appointment at SPINE..</p>
                                            <span class="btn" id="contact">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/privacy-icn-hover.png">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/privacy-icn.png">
                                                </span>
                                            </div>
                                            <h2>Privacy And Legal</h2>
                                            <p>At SPINE center, we are committed to protecting your privacy..</p>
                                            <span class="btn" id="privacy">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <!--<card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/ourStaff-hover.png">
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/ourStaff.png">
                                                </span>
                                            </div>
                                            <h2>Our Staff</h2>
                                            <p>Our dedicated team provides expert, compassionate care, prioritizing your spinal health journey.</p>
                                            <span class="btn" id="our-staff">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>-->
                        </section>
                    </div>
                    <!--- Card Menu Section : End -->
                    
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <!--- Our Physician Section : Start --->
                                <section>
                                    <div class="doctor-box mt-5">
                                        <div class="container">
                                            <div class="row d-flex align-items-start">
                                                <?php
                                                $getPhysician = $db->get('contents', array('type'=>'about-meet-doctor'), 'title, subtitle, image, label, description');
                                                if($getPhysician!=false){
                                                    ?>
                                                    <div class="col-md-8 col-12">
                                                        <h2>Meet The Doctor</h2>
                                                    </div>
                                                    <div class="col-md-4 col-12 d-flex justify-content-md-end">
                                                        <button class="submit-btn-sml mb-4" data-bs-toggle="modal" data-bs-target="#exampleModal">Make an Appointment</button>
                                                    </div>
                                                    <div class="col-md-3 col-12">
                                                        <div class="img">
                                                            <img src="uploads/about/<?php echo $getPhysician->image?>" alt="<?php echo $getPhysician->title?>">
                                                            <div class="text-center">
                                                                <h4 class="d-inline mb-0" style="font-size: 18px;"><?php echo $getPhysician->title; ?></h4>,
                                                                <span class="d-inline"><?php echo $getPhysician->subtitle; ?></span>
                                                            </div>
                                                            <div class="orange-clr text-center">
                                                                <?php echo $getPhysician->label?><br>
                                                            </div>
                                                            <div class="text-center">NPI Number: 1962711937</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-9 col-12">
                                                        <div class="text">
                                                            <!--<div class="counter-wrp">
                                                                <div class="row">
                                                                    <div class="four col-lg-4 col-md-6 col-12">
                                                                        <div class="counter-box colored">  <span class="counter">2147</span> <div class="plus">+</div>
                                                                            <p>Happy Customers</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="four col-lg-4 col-md-6 col-12">
                                                                        <div class="counter-box"> <span class="counter">15</span> <div class="plus-dark">+</div>
                                                                            <p>Years of Experience</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="four col-lg-4 col-md-6 col-12">
                                                                        <div class="counter-box"><span class="counter">100</span><div class="plus-dark">+</div>
                                                                            <p>Surgeries</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div> -->

                                                            <p class="mt-3"><?php echo $getPhysician->description?></p>

                                                           

                                                            <?php
                                                            $getDrSpec = $db->get('about_doctor_specialities', array('#all'=>1, '#srt'=>'srt asc'), 'title');
                                                            if(!empty($getDrSpec->data)){
                                                                ?>
                                                                <h5 class="mt-3">SPECIALTIES</h5>
                                                                <ul class="list-specialties mb-4">
                                                                    <?php
                                                                    foreach($getDrSpec->data as $spec){
                                                                        ?>
                                                                        <li><?php echo $spec->title?></li>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </ul>
                                                                <?php
                                                            }
                                                            ?>

                                                            <div id="owl-demo" class="owl-carousel mt-4 mb-4">
                                                                <div class="item">
                                                                    <img src="<?php echo $assetUrl?>images/membership/State-Medical-logo.jpg" class="img-fluid">
                                                                </div>
                                                                <div class="item">
                                                                    <img src="<?php echo $assetUrl?>images/membership/ao-logo.jpg" class="img-fluid">
                                                                </div>
                                                                <div class="item">
                                                                    <img src="<?php echo $assetUrl?>images/membership/International-Society-logo.jpg" class="img-fluid">
                                                                </div>
                                                                <div class="item">
                                                                    <img src="<?php echo $assetUrl?>images/membership/North-American-logo.jpg" class="img-fluid">
                                                                </div>
                                                                <div class="item">
                                                                    <img src="<?php echo $assetUrl?>images/membership/assi-logo.jpg" class="img-fluid">
                                                                </div>
                                                                <div class="item">
                                                                    <img src="<?php echo $assetUrl?>images/membership/texas-medical-association.jpg" class="img-fluid">
                                                                </div>
                                                            </div>
                                                            <a href="about-the-doctor/?tab=biography" class="rounded-btn">View more</a>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }else{
                                                    ?>
                                                    <div class="col-md-8 col-12">
                                                        <div class="text">
                                                            <h2>Meet the Doctor</h2>
                                                            <p>This section is under construction. Please check back later</p>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            <!--- Our Physician Section : End --->
                            <!--- Philosophy Section : Start --->
                            <section>
                                <div>
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 col-12">
                                                <div class="text">
                                                    <h2>Philosophy</h2>
                                                    <p>At S.P.I.N.E. center, we believe in combining advanced medical technologies with compassionate care to deliver unparalleled spine treatment. By educating our patients and tailoring our approach to their unique needs, we ensure optimal outcomes and set the standard for spinal health excellence</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="text-img-box p-4">
                                                    <h3>Mission Statement</h3>
                                                    <P>We are committed to providing exceptional spine care by seamlessly integrating cutting-edge medical advancements and minimal invasiveness with compassionate, personalized treatment.</P>
                                                    <p>We are dedicated to understanding patients with pain and fostering an environment where every individual's spinal health needs are met with the utmost empathy and care.</p>
                                                    <P>With Our focus on early diagnosis and proactive treatment, we aim to offer a cure or minimize pain and dysfunction, enabling a swift return to productive activity levels.</P>

                                                    
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="text-img-box p-4">
                                                    <h3>Vision Statement</h3>
                                                    <P>Our unwavering vision is to vastly improve the lives of individuals with spinal conditions and effectively alleviate patient's pain. S.P.I.N.E. Center is dedicated to setting new standards in exceptional spine surgical care, making us the un rivalled choice for all spinal health needs.</P>
                                                    <p>We envision us to promote timely access for all individuals to cutting-edge treatments that are revolutionizing rapid spinal recovery and rehabilitation.</p>
                                                    <p>Furthermore, we will proudly serve as staunch advocates for community health, ambitiously giving back to society through research, education, health awareness, and proactive preventive health measures.</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 mt-5 mx-auto">
                                                <h3 class="text-center ">Practice Philosophy</h3>
                                                <p class="text-center">At the S.P.I.N.E. center, our practice philosophy centers  on delivering personalized, high-quality spine care by integrating advanced medical technologies and compassionate care.</p>
                                                <div class="h-100 d-flex justify-content-center align-items-center mt-4">
                                                    <a href="practice-philosophy/" class="rounded-btn">View more<i class="bi bi-arrow-right-short"></i></a>
                                                </div>
                                                <!--	
                                                <video width="100%" height="350" controls>
                                                <source src="movie.mp4" type="video/mp4">
                                                <source src="movie.ogg" type="video/ogg">
                                                    Your browser does not support the video tag.
                                                </video>
                                                -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Philosophy Section : End --->
                            <!--- Service Section : Start --->
                            <section>
                                <div>
                                    <div class="container">
                                        <div class="row d-flex ">

											<h2 class="mb-4">Our Service</h2>

											<div class="col-lg-4 ">
												<div class="text text-img-box p-4 d-flex flex-column h-100">
													<P class="blod-text">Diagnosis</P>
													<p class="blod-text">Same Day Spine Surgeries</p>
													<p class="blod-text">Interventional Pain Management</p>

                                                    <div class="service-ul-wrp"> 
                                                        <ul>
                                                            <li>Pain Injections</li>
                                                            <li>Radiofrequency Ablation</li>
                                                            <li>Spinal Cord Stimulators</li>
                                                            <li>Peripheral Nerve Stimulators</li>
                                                            <li>Kyphoplasty and Vertebroplasty</li>
                                                        </ul>
                                                    </div>

													<p class="blod-text">Motion Preservation Surgery</p>
                                                    <div class="service-ul-wrp"> 
                                                        <ul>
                                                            <li>Disc Replacements</li>
                                                            <li>Interspinous Stabilizations</li>
                                                        </ul>
                                                    </div>
												</div>
											</div>

											<div class="col-lg-4 ">
												<div class="text text-img-box p-4 d-flex flex-column h-100">
													<P class="blod-text">Endoscopic Spine Surgery</P>
                                                    <div class="service-ul-wrp"> 
                                                        <ul>
                                                            <li>Endoscopic Decompression</li>
                                                            <li>Endoscopic Rhizotomies</li>
                                                            <li>Endoscopic Discectomy</li>
                                                            <li>Endoscopic Spine Fusions</li>
                                                        </ul>
                                                    </div>

                                                    <p class="blod-text">Decompression</p>
                                                    <div class="service-ul-wrp"> 
                                                        <ul>
                                                            <li>Minimally invasive decompressions</li>
                                                            <li>Endoscopic Decompression</li>
                                                            <li>Microdiscectomy</li>
                                                            <li>Laminectomies</li>
                                                            <li>Indirect decompression with Spacers.</li>
                                                        </ul>
                                                    </div>

												</div>
											</div>

											<div class="col-lg-4 ">
												<div class="text text-img-box p-4 d-flex flex-column h-100">
													<P class="blod-text">Spine Fusion</P>
                                                    <div class="service-ul-wrp"> 
                                                        <ul>
                                                            <li>Minimally Invasive TLIF (Transforaminal Interbody Fusion)</li>
                                                            <li>ELIF (Extreme Lateral Interbody Fusion)</li>
                                                            <li>OLIF (Oblique Lateral Lumbar Interbody Fusion)</li>
                                                            <li>ALIF (Anterior Lumbar Interbody Fusion)</li>
                                                            <li>Posterolateral fusion</li>
                                                            <li>Stabilization with Screws and Rods</li>
                                                            
                                                        </ul>
                                                    </div>

													<p class="blod-text">Sacroiliac Joint Fusion</p>
													<p class="blod-text">Revision Spine Surgery</p>
													<p class="blod-text">Deformity Correction Surgeries</p>
													<p class="blod-text">Spine Osteotomies</p>
												</div>
											</div>
                                            <div class="h-100 d-flex justify-content-center align-items-center mt-4">
                                                <a href="services/" class="rounded-btn">Explore services<i class="bi bi-arrow-right-short"></i></a>
                                            </div>
										</div>
                                    </div>
                                </div>
                            </section>
                            <!--- Service Section : End --->
                            <!--- Providers Section : Start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex  mt-5">
                                            <div class="col-lg-12 col-12 mb-4">
                                                <div class="text-img-box">
                                                    <div class="text ">
                                                        <h2>Collaborating Providers</h2>
                                                        <p>Our team at SPINE center  is composed of highly skilled and compassionate professionals, including lead spine surgeon and support personnel. Dedicated to providing exceptional patient care, our team combines expertise and advanced technology to ensure optimal outcome and a positive experience.</p>
                                                        <p>Our team at SPINE center is dedicated to working collaboratively to ensure the highest quality spine care. Inspired by Henry Ford’s words,“ Coming together is a beginning, staying together is progress, and working together is success, ”we emphasize the importance of teamwork.</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php
                                            $getStaffList = $db->get('about_staffs', array('#all'=>1, '#srt'=>'srt asc'), 'name, image, link, description');
                                            if(!empty($getStaffList->data)){
                                                foreach($getStaffList->data as $stf){
                                                    ?>
                                                    <div class="col-lg-3 mb-4">
                                                        <div class="text-img-box border ">
                                                            <?php
                                                            if($stf->image!=''){
                                                                ?>
                                                                <img class="card-img-top" src="uploads/our-staffs/<?php echo $stf->image?>" alt="<?php echo $stf->name?>">
                                                                <?php
                                                            }
                                                            ?>
                                                            <div class="card-body p-4">
                                                                <h4 class="title-4 text-center"><?php echo $stf->name?></h4>
                                                                <?php
                                                                if($stf->description!=''){
                                                                    ?>
                                                                    <p class="text-center"><?php echo nl2br($stf->description)?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                                <?php
                                                                if($stf->link!=''){
                                                                    ?>
                                                                    <div  class="h-100 d-flex justify-content-center align-items-center mt-3">
                                                                        <a href="<?php echo $stf->link?>" target="_blank" class="sml-orange-btn">Visit Website</a>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Providers Section : End --->
                            <!--- Partners Section : Start --->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 col-12 mb-4">
                                                <div class="text">
                                                    <h2>Partners</h2>
													<p>Our partners at SPINE center include leading healthcare institutions, medical device manufactures, and research organizations. These collaborations enhance our ability to provide cutting edge treatment and comprehensive spine care, ensuring our patients receive the highest quality services and the latest advancement in spinal health.</p>
                                                </div>
                                            </div>

                                            <?php
                                            $getPartnerList = $db->get('about_our_partners', array('#all'=>1, '#srt'=>'srt asc'), 'title, link, image, description');
                                            if(!empty($getPartnerList->data)){
                                                foreach($getPartnerList->data as $prt){
                                                    ?>
                                                    <div class="col-lg-4 mb-4">
                                                        <div class="text-img-box border ">
                                                            <?php
                                                            if($prt->image!=''){
                                                                ?>
                                                                <img class="card-img-top" src="uploads/our-partners/<?php echo $prt->image?>" alt="<?php echo $prt->title?>">
                                                                <?php
                                                            }
                                                            ?>
                                                            <div class="card-body p-4">
                                                            <h4 class="title-4 text-center"><?php echo $prt->title?></h4>
                                                                <p class="card-text text-center">
                                                                    <?php echo $prt->description!=''?$prt->description:''?>
                                                                </p>
                                                                <?php
                                                                if($prt->link!=''){
                                                                    ?>
                                                                    <div  class="h-100 d-flex justify-content-center align-items-center mt-3">
                                                                        <a href="<?php echo $prt->link?>" target="_blank" class="sml-orange-btn">Visit Website</a>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Partners Section : End --->
                            <!--- Media Section : Start --->
                            <section>
                                <div class="text-img-box">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <div class="col-lg-8 col-12">
                                                <div class="text">
                                                    <h2>Media</h2>
                                                    <p>Our media section at SPINE center offers the latest news, articles, and updates about our innovative treatment, patient success stories, and expert insights from our medical team. Stay informed about our advancement in spine care and community outreach through our regularly updated media content.</p>
                                                    <a href="media/" class="rounded-btn">Explore Media <i class="bi bi-arrow-right-short"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-12 p-0">
                                                <div class="img">
                                                    <img src="<?php echo $assetUrl?>images/inner-pages/about/media.jpg" class="img-fluid" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Media Section : End --->
                            <!--- Contact Section : Start --->
                            <section>
                                <div class="">
                                    <?php include("includes/contact-section.php")?>
                                </div>
                            </section>
                            <!--- Contact Section : End --->
                            <!--- Privacy & Legal Section : Start --->
                            <section>
                                <div class="text-img-box">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <div class="col-md-8 col-12">
                                                <div class="text">
                                                    <h2>Privacy And Legal</h2>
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
                            <!--- Privacy & Legal Section : End --->
                             <!--- Our Staff Section : Start --->
                            <!--<section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex  mt-5">
                                            <div class="col-lg-12 col-12 mb-4">
                                                <div class="text-img-box">
                                                    <div class="text ">
                                                        <h2>Our Staff</h2>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php
                                            $getStaffList = $db->get('contents', array('#all'=>1, '#srt'=>'srt asc', 'type'=>'about-staff'), 'title, image, description');
                                            if(!empty($getStaffList->data)){
                                                foreach($getStaffList->data as $stf){
                                                    ?>
                                                    <div class="col-lg-3 mb-4">
                                                        <div class="text-img-box border ">
                                                            <?php
                                                            if($stf->image!=''){
                                                                ?>
                                                                <img class="card-img-top" src="uploads/our-staffs/<?php echo $stf->image?>" alt="<?php echo $stf->title?>">
                                                                <?php
                                                            }
                                                            ?>
                                                            <div class="card-body p-4">
                                                                <h4 class="title-4 text-center"><?php echo $stf->title?></h4>
                                                                <?php
                                                                if($stf->description!=''){
                                                                    ?>
                                                                    <p class="text-center"><?php echo nl2br($stf->description)?></p>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </section>-->
                            <!--- Our Staff Section : End --->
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
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>

<?php 
$account->addfooterjs('about', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', $assetUrl.'js/staff.js', $assetUrl.'js/about.js', $assetUrl.'js/timer.js'));
?>

