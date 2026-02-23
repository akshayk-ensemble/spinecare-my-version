<style>
    .font-18 {font-size: 18px !important;}
    .short-p{text-align: center;color: #ffffff;font-size: 22px;font-weight: 600;text-shadow: 1px 4px 13px rgba(0, 0, 0, 0.71);}
    .short-p span {display: inline;}
</style>
<!-- Banner : Start -->
<section class="hero">
    <?php include("includes/header.php"); ?>
    <!--- Banner Video : Start -->
    <?php
    $homeVideo = $db->get('contents', array('type'=>'home-mainbanner'), 'title, image');
    if($homeVideo!=false){
        ?>
        <div id="home-top-video">
            <video controls autoplay loop muted playsinline>
                <source src="uploads/home/<?php echo $homeVideo->image?>" type="video/mp4">
            </video>
        </div>

        <div class="home-content">
            <div class="container">
                <div class="row">
                    <h1><?php echo nl2br($homeVideo->title)?></h1>
                    <p class="short-p">
                        <span>Dr. Bhandarkar is accepting new patients.</span>
                        <span>For Appointment, <a href="sms:+1<?php echo str_replace('-', '', $options->whatsapp)?>?body=Hi, I would like to make an appointment." class="rounded-btn" style="padding: 3px 5px;font-size: 15px;">Text now</a></span>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    <!--- Banner Video : End -->
    <!--- Banner Menu : Start -->
    <div class="box-total-wrp">
        <div class="container">
            <div class="row">
                <div class="wrp">

                    <a href="#about">
                        <div class="white-box">
                            <div class="d-flex flex-column justify-content-center align-items-center ">
                                <i><img src="<?php echo $assetUrl?>images/icns/about-icn.svg"></i>
                                <h3>About us</h3>
                                <p>Discover the story behind our commitment to healthcare excellence.</p>
                            </div>
                        </div>
                    </a>
                    <a href="#patients">
                        <div class="orange-box">
                            <div class="d-flex flex-column justify-content-center align-items-center ">
                                <i><img src="<?php echo $assetUrl?>images/icns/patients-icn.svg"></i>
                                <h3>Patients</h3>
                                <p>Your journey to wellness starts here, with personalized care and support</p>
                            </div>
                        </div>
                    </a>
                    <a href="#practice">
                        <div class="white-box">
                            <div class="d-flex flex-column justify-content-center align-items-center ">
                                <i><img src="<?php echo $assetUrl?>images/icns/practice.svg"></i>
                                <h3>Practice</h3>
                                <p>Learn how we blend expertise and compassion to redefine healthcare standards.</p>
                            </div>
                        </div>
                    </a>
                    <a href="#Physicians">
                        <div class="orange-box">
                            <div class="d-flex flex-column justify-content-center align-items-center ">
                                <i><img src="<?php echo $assetUrl?>images/icns/medical.svg"></i>
                                <h3>Physicians/Medical Personnel</h3>
                                <p>Resources and references tailored for healthcare professionals seeking knowledge and support.</p>
                            </div>
                        </div>
                    </a>
                    <a href="#Philanthropy">
                        <div class="white-box">
                            <div class="d-flex flex-column justify-content-center align-items-center ">
                                <i><img src="<?php echo $assetUrl?>images/icns/philanthropy-icn.svg"></i>
                                <h3>Philanthropy</h3>
                                <p>Join us in making a difference; together, we're healing communities and changing lives.</p>
                            </div>
                        </div>
                    </a>

                </div>
            </div>
        </div>
    </div>
    
    <div id="myID" class="bottomMenu hide">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav mx-auto">
                        <a class="nav-link" aria-current="page" href="#about">
                            <div class="normal-div"><i><img src="<?php echo $assetUrl?>images/icns/about-icn-sml.svg"></i></div> <div class="hover-div"><i><img src="<?php echo $assetUrl?>images/icns/about-icn-sml-hover.svg"></i></div> 
                            About us
                        </a>
                        <a class="nav-link" href="#patients">
                            <div class="normal-div"><i><img src="<?php echo $assetUrl?>images/icns/patients-icn-sml.svg"></i></div> 
                            <div class="hover-div"><i><img src="<?php echo $assetUrl?>images/icns/patients-icn-sml-hover.svg"></i></div>
                            Patients
                        </a>
                        <a class="nav-link" href="#practice">
                            <div class="normal-div"><i><img src="<?php echo $assetUrl?>images/icns/practice-icn-sml.svg"></i></div> 
                            <div class="hover-div"><i><img src="<?php echo $assetUrl?>images/icns/practice-icn-sml-hover.svg"></i></div>
                            Practice
                        </a>
                        <a class="nav-link" href="#Physicians">
                            <div class="normal-div"><i><img src="<?php echo $assetUrl?>images/icns/medical-icn-sml.svg"></i></div> 
                            <div class="hover-div"><i><img src="<?php echo $assetUrl?>images/icns/medical-icn-sml-hover.svg"></i></div>
                            Physicians
                        </a>
                        <a class="nav-link" href="#Philanthropy"> 
                            <div class="normal-div"><i><img src="<?php echo $assetUrl?>images/icns/philanthropy-icn-sml.svg"></i></div> 
                            <div class="hover-div"><i><img src="<?php echo $assetUrl?>images/icns/philanthropy-icn-sml-hover.svg"></i></div>
                            Philanthropy
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <!--- Banner Menu : End -->
</section>
<!-- Banner : End -->
<!--- Marquee Section : Start --->
<?php
$getMarquee = $db->get('home_marquee', array('#all'=>1, '#srt'=>'srt asc'));
if(!empty($getMarquee->data)){
    ?>
    <section class="flash-news">
        <div class="container">
            <div class="row">
                <div class='marquee'>
                    <ul>
                        <?php
                        foreach($getMarquee->data as $mrq){
                            ?>
                            <li> <?php echo $mrq->title?> &nbsp; &nbsp; &nbsp;<span>.</span></li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- Marquee Section : End --->
<!--- Sub Banner Section : Start --->
<?php
$getBanner = $db->get('home_subbanner', array('#all'=>1, '#srt'=>'srt asc'));
if(!empty($getBanner->data)){
    ?>
    <section class="section-one">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <?php
                foreach($getBanner->data as $i=>$ban){
                    // Determine variation based on index
                    $variation = ($i % 3) + 1;
                    $cardNumber = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="modern-service-card card-variation-<?php echo $variation?>" style="background-image:url(uploads/home/<?php echo $ban->bimage?>)">
                            <div class="card-body-content">
                                <span class="card-number"><?php echo $cardNumber?>.</span>
                                <h2><?php echo $ban->title?></h2>
                                <p><?php echo $ban->description?></p>
                                
                                <?php if($ban->btn_label!='' && $ban->btn_link!=''){ ?>
                                    <a href="<?php echo $ban->btn_link?>" class="card-btn">
                                        <?php echo $ban->btn_label?> <i class="bi bi-arrow-right"></i>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- Sub Banner Section : End --->
<!--- About Section : Start --->
<?php
$getAbout = $db->get('contents', array('type'=>'home-about'), 'title, description, image');
if($getAbout!=false){
    ?>
    <section class="about-sec" id="about" style="background-image:url(uploads/home/<?php echo $getAbout->image?>)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-12 order-2 order-lg-1  order-md-1">
                    <h2><?php echo $getAbout->title?></h2>
                    <p class="mt-4 mb-5 font-18"><?php echo $getAbout->description?></p>
                </div>
                <div class="col-lg-2 col-md-2 col-12  order-1 order-lg-2  order-md-2">
                    <div class="next">
                        <a href="about/"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="wrp">
                            <a href="about/?tab=physician">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/physician-icn-hover.png"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/physician-icn.png"></i>
                                        <h3>Our Physician</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=philosophy">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/philanthropy-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/philosophy-icn.svg"></i>
                                        <h3>Philosophy</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=service">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/service-icn.svg"></i>
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/service-icn-hover.svg"></i>
                                        <h3>Services</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=staff">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/staff-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/staff-icn.svg"></i>
                                        <h3>Collaborating Providers</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=partner">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/partners-icn-hover.png"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/partners-icn.png"></i>
                                        <h3>Partners</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=media">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/media-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/media-icn.svg"></i>
                                        <h3>Media</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=contact">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/contact-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/contact-icn.svg"></i>
                                        <h3>Contact Us</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="about/?tab=privacy">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/privacy-icn-hover.png"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/privacy-icn.png"></i>
                                        <h3>Privacy and Legal</h3>
                                    </div>
                                </div>
                            </a>
                            <!--<a href="about/?tab=our-staff">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php //echo $assetUrl?>images/icns/ourStaff-hover.png"></i>
                                        <i class="hover"><img src="<?php //echo $assetUrl?>images/icns/ourStaff.png"></i>
                                        <h3>Staff</h3>
                                    </div>
                                </div>
                            </a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- About Section : End --->
<!--- Patients Section : Start --->
<?php
$getPatient = $db->get('contents', array('type'=>'home-patient'), 'title, description, image');
if($getPatient!=false){
    ?>
    <section class="patients-sec" id="patients" style="background-image:url(uploads/home/<?php echo $getPatient->image?>)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-12 order-2 order-lg-1  order-md-1">
                    <h2><?php echo $getPatient->title?></h2>
                    <p class="mt-4 mb-5 font-18"><?php echo $getPatient->description?></p>
                </div>
                <div class="col-lg-2 col-md-2 col-12  order-1 order-lg-2  order-md-2">
                    <div class="next">
                        <a href="patient/"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="wrp">
                            <a href="patient/?tab=finance">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/finances-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/finances-icn.svg"></i>
                                        <h3>Finances</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="patient/?tab=appointment">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/appointment-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/appointment-icn.svg"></i>
                                        <h3>Make an Appointment</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="patient/?tab=education">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/education-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/education-icn.svg"></i>
                                        <h3>Patient Education</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="patient/?tab=research">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/research-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/research-icn.svg"></i>
                                        <h3>Research</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="patient/?tab=testimonial">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/testimonial-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/testimonial-icn.svg"></i>
                                        <h3>Patient Testimonial</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="patient/?tab=virtual">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/virtual-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/virtual-icn.svg"></i>
                                        <h3>Virtual Second Opinion</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="patient/?tab=selfpay">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/donation-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/donation-icn.svg"></i>
                                        <h3>Self Pay Option</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="videos/">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/video.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/video-hover.svg"></i>
                                        <h3>Videos</h3>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- patients Section : End --->
<!--- Physicians Section : Start --->
<?php
$getPhysician = $db->get('contents', array('type'=>'home-physician'), 'title, description, image');
if($getPhysician!=false){
    ?>
    <section class="physician-sec" id="Physicians" style="background-image:url(uploads/home/<?php echo $getPhysician->image?>)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-12 order-2 order-lg-1  order-md-1">
                    <h2><?php echo $getPhysician->title?></h2>
                    <p class="mt-4 mb-5 font-18"><?php echo $getPhysician->description?></p>
                </div>
                <div class="col-lg-2 col-md-2 col-12  order-1 order-lg-2  order-md-2">
                    <div class="next">
                        <a href="physician/"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="wrp">
                            <a href="physician/?tab=blogs">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/blog-one.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/blog-one-hover.svg"></i>
                                        <h3>Blog For Physicians</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="physician/?tab=spine-mcq">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/spine-one.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/spine-one-hover.svg"></i>
                                        <h3>Spine MCQ</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="physician/?tab=video-presentation">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/video.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/video-hover.svg"></i>
                                        <h3>Video Presentation</h3>
                                    </div>
                                </div>
                            </a>
                            <a href="physician/?tab=testimonial">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/testi.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/testi-hover.svg"></i>
                                        <h3>Physician Testimonials</h3>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- Physicians Section : End --->
<!--- Practice Section : Start --->
<?php
$getPractice = $db->get('contents', array('type'=>'home-practice'), 'title, description, image');
if($getPractice!=false){
    ?>
    <section class="practice-sec" id="practice" style="background-image:url(uploads/home/<?php echo $getPractice->image?>)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-12 order-2 order-lg-1  order-md-1">
                    <h2><?php echo $getPractice->title?></h2>
                    <p class="mt-4 mb-5 font-18"><?php echo $getPractice->description?></p>
                </div>
                <div class="col-lg-2 col-md-2 col-12  order-1 order-lg-2  order-md-2">
                    <div class="next">
                        <a href="practice/"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="row">
                        <div class="wrp">
                            <a href="practice/">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/physician-icn-hover.png"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/physician-icn.png"></i>
                                        <h3>Login</h3>

                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- Practice Section : End --->
<!--- Philanthropy Section : Start --->
<?php
$getPhilanthropy = $db->get('contents', array('type'=>'home-philanthropy'), 'title, description, image');
if($getPhilanthropy!=false){
    ?>
    <section class="philanthropy-sec" id="Philanthropy" style="background-image:url(uploads/home/<?php echo $getPhilanthropy->image?>)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-12 order-2 order-lg-1  order-md-1">
                    <h2><?php echo $getPhilanthropy->title?></h2>
                    <p class="mt-4 mb-5 font-18"><?php echo $getPhilanthropy->description?></p>
                </div>
                <div class="col-lg-2 col-md-2 col-12  order-1 order-lg-2  order-md-2">
                    <div class="next">
                        <a href="philanthropy/"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="wrp">
                            <a href="javascript:;">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/donation-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/donation-icn.svg"></i>
                                        <h3>Donation</h3>

                                    </div>
                                </div>
                            </a>
                            <a href="javascript:;">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/charities-icn-hover.svg"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/charities-icn.svg"></i>
                                        <h3>Other Charities</h3>

                                    </div>
                                </div>
                            </a>
                            <a href="https://sahishnu-foundation.com" target="_blank">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/foundation-1-icn-hover.png"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/foundation-1-icn.png"></i>
                                        <h3>SAHISHNU Foundation</h3>

                                    </div>
                                </div>
                            </a>
                            <a href="javascript:;">
                                <div class="white-box">
                                    <div class="d-flex flex-column justify-content-center align-items-center ">
                                        <i class="normal"><img src="<?php echo $assetUrl?>images/icns/foundation-2-icn-hover.png"></i>
                                        <i class="hover"><img src="<?php echo $assetUrl?>images/icns/foundation-2-icn.png"></i>
                                        <h3>SOCH Foundation</h3>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>
<!--- Philanthropy Section : End --->

<?php 
$popup = $db->get('contents', array('type'=>'home-popup'));
if(intval($popup->subtitle)>0){
?>
<!-- Modal -->
<div class="modal fade" id="HomePopupModal" tabindex="-1" aria-labelledby="HomePopupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="text-light"><?php echo $popup->title?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-div pt-0 pb-0">
                    <?php 
                    if($popup->image!=''){
                        ?>
                        <img src="uploads/home/<?php echo $popup->image?>" style="max-width: 100%;" >
                        <?php 
                    }
                    if($popup->description!=''){
                       ?>
                       <div class="mt-3"><?php echo $popup->description?></div>
                       <?php
                    }
                    if($popup->label!='' && $popup->link!=''){
                       ?>
                       <div class="h-100 d-flex justify-content-center align-items-center">
                            <a class="submit-btn-sml mt-4 submitBtn" href="<?php echo $popup->link?>"><?php echo $popup->label?></a>
                        </div>
                        <?php 
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('load', function () {
      var homePopup = new bootstrap.Modal(document.getElementById('HomePopupModal'));
      homePopup.show();
    });
  </script>
<?php 
}
?>
