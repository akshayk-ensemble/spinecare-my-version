<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';
?>

<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Testimonial</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner privacy-div">
    <!-- Menu Tab : Start -->
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/patient-icn-2-hover.svg" alt="">
                                    Patient Testimonials
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/physician-icn-2-hover.svg" alt="">
                                    Physician Testimonials
                                </div>
                            </span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Menu Tab : End -->
    <div class="container scroller" >
        <div class="row">
            <div class="">
                <div class="about-content">
                    <!-- Menu Card : Start -->
                    <div id="about_content">
                        <section id="grid_wrapper" class="init">
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/patient-icn-2.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/patient-icn-2-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Patient Testimonials</h2>
                                            <p>Patient testimonials highlighting experiences and positive outcomes from treatment...</p>
                                            <span class="btn" id="patient">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/physician-icn-2.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/physician-icn-2-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Physician Testimonials</h2>
                                            <p>Physician testimonials sharing experiences, expertise, and patient care insights...</p>
                                            <span class="btn" id="physician">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    <!-- Menu Card : End -->
                    <!-- Menu Content : Start -->
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <!--- Patient Testimonial Section : Start -->
                            <section>
                                <div class="doctor-box mt-5">
                                    <div class="container">
                                        <div class="row">
                                            <h2 class="mb-5">Patient Testimonial</h2>
                                            <?php
                                            $getTestimonial = $db->get('testimonial', array('type'=>'patient', '#all'=>1, '#srt'=>'id desc'), 'name, description');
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
                                                            <div class="mt-3 ms-3">
                                                            <!--<p>4.8</p>-->
                                                            </div>
                                                        </div>
                                                        </div>
                                                            <h5><?php echo $testi->name?></h5>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                            }else{
                                                ?>
                                                <p>This section is under construction. Please check back later</p> 
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!---  Patient Testimonial Section : End -->
                            <!--- Terms Of Use Section : Start -->
                            <section>
                                <div class="mt-5">
                                    <div class="container">
                                        <div class="row">
                                            <h2 class="mb-5">Physician Testimonial</h2>
                                            <?php
                                            $getTestimonial = $db->get('testimonial', array('type'=>'physician', '#all'=>1, '#srt'=>'id desc'), 'name, description, designation');
                                            if(!empty($getTestimonial->data)){
                                                foreach($getTestimonial->data as $testi){
                                                    ?>
                                                    <div class="col-lg-4 mt-3">
                                                        <div class="testi-box">
                                                            <div class="round"><i class="fa fa-quote-right"></i></div>
                                                            <P class="mt-3"><?php echo $testi->description?></p>
                                                            <h5><?php echo $testi->name?></h5>
                                                            <p class="text-dark"><?php echo $testi->designation?></p>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                            }else{
                                                ?>

                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Terms Of Use Section : End -->
                        </div>
                    </div>
                    <!-- Menu Content : End -->
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var activeTab = '<?php echo $activeTab?>';
</script>

<?php 
$account->addfooterjs('testimonial', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js'));
?>