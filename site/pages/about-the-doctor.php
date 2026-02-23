<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';
?>

<style>
    .color-btn{background-color: #0A1E44;border: none;font-family: "Open Sans", sans-serif;font-size: 14px;color: white;padding: 12px 20px;border-radius: 3px;display: inline-flex;align-items: center;justify-content: center;}
    .color-btn:hover {background-color: #FF7537;color: #FFFFFF;}
</style>

<section class="hero">
    <?php include("includes/header.php");?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>About the Doctor</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner" >
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/biography-icn-hover.svg" alt="">
                                    Biography
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/education-icn-1-hover.svg" alt="">
                                    Education
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/publication-icn-hover.svg" alt="">
                                    Publication
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/endorsements-icn-hover.svg" alt="">
                                    Endorsements
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/membership-icn-hover.svg" alt="">
                                    Membership
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/media-icn.svg" alt="">
                                    Media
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
                                                    <img src="<?php echo $assetUrl?>images/icns/biography-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/biography-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Biography</h2>
                                            <p>Dr. Amit Bhandarkar, MD, is an accomplished.. </p>
                                            <span class="btn" id="biography">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/education-icn-1.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/education-icn-1-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Education</h2>
                                            <p>Part I–Successfully completed–June 2018 § Part II–Scheduled.. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/publication-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/publication-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Publication</h2>
                                            <p>Jairam J, Dasgupta B, Bhandarkar A. Fixation..  </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/endorsements-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/endorsements-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Endorsements</h2>
                                            <p>Highly skilled spine specialist, providing exceptional care and lasting relief...</p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/membership-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/membership-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Membership</h2>
                                            <p>Illinois State Medical Society, Southern Illinois Medical ..</p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/media-icn-hover.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/media-icn.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Media</h2>
                                            <p>At S3 Spine Center, we specialize in cutting edge treatments..</p>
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
                            <!--- Biography Section : Start -->
                            <section>
                                <div class="doctor-box mt-5">
                                    <div class="container">
                                        <div class="row d-flex align-items-start">
                                            <?php
                                            $getDrBio = $db->get('contents', array('type'=>'about-doctor-biography'), 'title, description, image, link');
                                            if($getDrBio!=false){
                                                ?>
                                                <div class="col-md-3 col-12 sticky-new" >
                                                    <?php include('includes/about-sticky.php')?>
                                                </div>
                                                <div class="col-md-9 col-12">
                                                    <div class="text">
                                                        <h4><?php //echo $getDrBio->title?></h4>
                                                        <div style="margin-bottom: 25px;">
                                                            <?php
                                                            if($getDrBio->link!=''){
                                                                ?>
                                                                <a href="uploads/about/<?php echo $getDrBio->link?>" target="_blank" class="rounded-btn">View CV<i class="bi bi-arrow-right-short"></i></a>
                                                                <?php
                                                            }
                                                            ?>
                                                            <a href="doctor-certificate/" class="color-btn ms-3">Certificates</a>
                                                        </div>

                                                        <div><?php echo $getDrBio->description?></div>
                                                    </div>
                                                </div>
                                                <?php
                                            }else{
                                                ?>
                                                <div class="col-lg-12 col-12">
                                                    <div class="text">
                                                        <h2>Biography</h2>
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
                            <!--- Biography Section : End -->
                            <!--- Education Section : Start -->
                            <section>
                                <div>
                                    <div class="container">
                                        <div class="">
                                            <div class="row mt-3">
                                                <?php
                                                $getDrEdu = $db->get('contents', array('type'=>'about-doctor-education'), 'title, description');
                                                if($getDrEdu!=false){
                                                    ?>
                                                    <div class="col-md-3 col-12">
                                                        <?php include('includes/about-sticky.php')?>
                                                    </div>
                                                    <div class="col-lg-9 col-12">
                                                        <div class=" text-img-box p-4 education mt-3">
                                                            <h2 class="mb-3"><?php echo $getDrEdu->title?></h2>
                                                            <div><?php echo $getDrEdu->description?></div>
                                                        </div> 
                                                    </div>
                                                    <?php
                                                }else{
                                                    ?>
                                                    <div class="col-lg-12 col-12">
                                                        <div class="text">
                                                            <h2>Education</h2>
                                                            <p>This section is under construction. Please check back later</p>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Education Section : End -->
                            <!--- Publication Section : Start -->
                            <section>
                                <div>
                                    <div class="container">
                                        <div>
                                            <div class="row mt-3">
                                                <?php
                                                $getDrPub = $db->get('contents', array('type'=>'about-doctor-publication'), 'title, description');
                                                if($getDrPub!=false){
                                                    ?>
                                                    <div class="col-md-3 col-12">
                                                        <?php include('includes/about-sticky.php')?>
                                                    </div>
                                                    <div class="col-lg-9 col-12">
                                                        <div class=" text-img-box p-4 education mt-3">
                                                            <h2 class="mb-3"><?php echo $getDrPub->title?></h2>
                                                            <div><?php echo $getDrPub->description?></div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }else{
                                                    ?>
                                                    <div class="col-lg-12 col-12">
                                                        <div class="text">
                                                            <h2>Publications and Presentations</h2>
                                                            <p>This section is under construction. Please check back later</p>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Publication Section : End -->
                            <!--- Endorsements Section : Start -->
                            <section>
                                <div>
                                    <div class="container">
                                        <div>
                                            <h2 class="mb-3">Endorsements</h2>
                                            <p>This page is under construction. Please check back later</p>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Endorsements Section : End -->
                            <!--- Memberships Section : Start -->
                            <section>
                                <div>
                                    <div class="container">
                                        <div>
                                            <div class="row mt-3">
                                                <?php
                                                $getDrMem = $db->get('contents', array('type'=>'about-doctor-membership'), 'title, description');
                                                if($getDrMem!=false){
                                                    ?>
                                                    <div class="col-lg-12">
                                                        <div class=" mt-3">
                                                            <h2 class="mb-3"><?php echo $getDrMem->title?></h2>
                                                        </div> 
                                                    </div>

                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/State-Medical-logo.jpg" class="card-img-top" alt="Illinois State Medical Society">
                                                            <div class="card-body">
                                                                <h5 class="card-title">Illinois State Medical Society</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/no-img.jpg" class="card-img-top" alt="Southern Illinois Medical Association">
                                                            <div class="card-body">
                                                                <h5 class="card-title">Southern Illinois Medical Association</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/International-Society-logo.jpg" class="card-img-top" alt="International Society for Advancement of Spine Surgery">
                                                            <div class="card-body">
                                                                <h5 class="card-title">International Society for Advancement of Spine Surgery</h5>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/North-American-logo.jpg" class="card-img-top" alt="North American Spine Society">
                                                            <div class="card-body">
                                                                <h5 class="card-title">North American Spine Society</h5>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/assi-logo.jpg" class="card-img-top" alt="Association of Spine Society of India">
                                                            <div class="card-body">
                                                                <h5 class="card-title">Association of Spine Society of India</h5>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 mt-3" >
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/ao-logo.jpg" class="card-img-top" alt="AO Spine Member North America">
                                                            <div class="card-body">
                                                                <h5 class="card-title">AO Spine Member North America</h5>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/American-Academy-logo.jpg" class="card-img-top" alt="American Academy of Neurological and Orthopedic Surgeons AANOS">
                                                            <div class="card-body">
                                                                <h5 class="card-title">American Academy of Neurological and Orthopedic Surgeons AANOS</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-3 mt-3">
                                                        <div class="card text-img-box">
                                                            <img src="<?php echo $assetUrl?>images/membership/texas-medical-association.jpg" class="card-img-top" alt="Texas Medical Association">
                                                            <div class="card-body">
                                                                <h5 class="card-title">Texas Medical Association</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <?php
                                                }else{
                                                    ?>
                                                    <div class="col-lg-12 col-12">
                                                        <div class="text">
                                                            <h2>Membership</h2>
                                                            <p>This section is under construction. Please check back later</p>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Memberships Section : End -->
                            <!--- Media Section : Start -->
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
                            <!--- Media Section : End -->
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
$account->addfooterjs('about-the-doctor', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js'));
?>