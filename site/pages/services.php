<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';
?>
<style>
    .service-horizontal-list ul {display: flex;flex-wrap: wrap;padding: 0;margin: 0;padding-left: 37px;}
    .service-horizontal-list ul li {flex: 1 0 33%;box-sizing: border-box;}
    .service-horizontal-list .condition-detail{color: #484848; text-decoration: none;border-bottom: 1px solid transparent; transition: border-color 0.5s ease; padding-bottom: 2px;}
    .service-horizontal-list .condition-detail span:hover {border-bottom: 1px solid #030D43;}
    .service-horizontal-list .condition-detail i{color: #FF7537 !important;}

    @media only screen and (max-width: 600px) {.service-horizontal-list ul li {flex: 1 1 100% !important;}}
     @media only screen and (min-width: 600px) and (max-width: 1024px) {.service-horizontal-list ul li {flex: 1 0 50% !important;}}
</style>
<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Services</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner service-div">
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/condition-icn-hover.svg" alt="">
                                    Conditions We Treat
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/consultation-icn-hover.svg" alt="">
                                    Consultations
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/pain-icn-hover.svg" alt="">
                                    Pain Procedures
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/surgeries-icn-hover.svg" alt="">
                                    Surgeries We Do
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/rehabilitation-icn-hover.svg" alt="">
                                    Rehabilitation & Recovery
                                </div>
                            </span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="container scroller">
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
                                                    <img src="<?php echo $assetUrl?>images/icns/condition-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/condition-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Conditions We Treat</h2>
                                            <p>At S.P.I.N.E. center, we treat a wide range of spinal.. </p>
                                            <span class="btn" id="conditions-we-treat">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/consultation-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/consultation-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Consultations</h2>
                                            <p>Consultations at S.P.I.N.E. center offers expert.. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/pain-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/pain-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Pain Procedures</h2>
                                            <p>At S.P.I.N.E. center, our interventional pain management.. </p>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/surgeries-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/surgeries-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Surgeries We Do</h2>
                                            <p>Same Day Spine Surgery is outpatient spine surgeries.. </p>
                                            <span class="btn" id="surgeries-we-do">View More</span>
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
                                                    <img src="<?php echo $assetUrl?>images/icns/rehabilitation-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/rehabilitation-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Rehabilitation & Recovery</h2>
                                            <p>Rehabilitation and recovery with physiotherapy at SPINE..</p>
                                            <span class="btn">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content mt-4">
                            <section>
                                <div class="doctor-box mt-5">
                                    <div class="container">
                                        <div class="row">

                                            <?php
                                            $getSerCond = $db->get('contents', array('type'=>'about-service-condition'), 'title, subtitle');
                                            if($getSerCond!=false){
                                                ?>
                                                <div class="col-lg-12">
                                                    <div class="">
                                                        <h3><?php echo $getSerCond->title?></h3>
                                                        <p><?php echo $getSerCond->subtitle?></p>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            ?>

                                            <?php
                                            $condCategory = $db->get('service_condition_category', array('#all'=>1, '#srt'=>'srt asc'), 'id, title');

                                            $condQry = 'SELECT `p`.`heading`, `p`.`slug`, `s`.`video`, `s`.`description` FROM `pages` `p` JOIN `service_condition` AS `s` ON `s`.`pageid`=`p`.`id` WHERE `s`.`catid` = :catid';
                                            $condStmt = $pdo->prepare($condQry);

                                            if(!empty($condCategory->data)){
                                                foreach($condCategory->data as $cat){
                                                    $condStmt->execute([':catid' => $cat->id]);
                                                    $condData = $condStmt->fetchAll(PDO::FETCH_OBJ);
                                                    ?>
                                                    <div class="col-lg-12 mb-3">
                                                        <div class="text text-img-box p-4 d-flex flex-column h-100">
                                                            <p class="blod-text-1"><?php echo $cat->title?></p>
                                                            <?php
                                                            if(!empty($condData)){
                                                                ?>
                                                                <div class="service-inner-ul-wrp service-horizontal-list">
                                                                    <ul>
                                                                        <?php
                                                                        foreach($condData as $cond){
                                                                            ?>
                                                                            <li>
                                                                                <?php
                                                                                if($cond->video!='' || $cond->description!=''){
                                                                                    ?>
                                                                                    <a href="<?php echo $cond->slug?>/" class="condition-detail">
                                                                                        <span><?php echo $cond->heading?></span>
                                                                                        <i class="bi bi-play-circle-fill me-2 text-primary"></i>
                                                                                    </a>
                                                                                    <?php
                                                                                }else{
                                                                                    ?>
                                                                                    <?php echo $cond->heading?>
                                                                                    <?php
                                                                                }
                                                                                ?>
                                                                            </li>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </ul>
                                                                </div>
                                                                <?php
                                                            }
                                                            ?>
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
                            <section>
                                <div class="">
                                    <div class="container">
                                        <?php
                                        $getSerCons = $db->get('contents', array('type'=>'about-service-consultation'), 'title, image, description, label, link');
                                        if($getSerCons!=false){
                                            ?>
                                            <div class="row d-flex align-items-center mt-5 text-img-box">
                                                <div class="col-lg-8 col-12">
                                                    <div class="text">
                                                        <h2><?php echo $getSerCons->title?></h2>
                                                        <div><?php echo $getSerCons->description?></div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-12 p-0">
                                                    <div class="img">
                                                        <img src="uploads/services/<?php echo $getSerCons->image?>" class="img-fluid" alt="<?php echo $getSerCons->title?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <?php
                                            if($getSerCons->link!=''){
                                                ?>
                                                <div class="row">
                                                    <div class="col-lg-8 mt-5 mx-auto">
                                                        <h3 class="text-center mb-4"><?php echo $getSerCons->label?></h3>
                                                        <video width="100%" height="350" controls>
                                                            <source src="uploads/services/<?php echo $getSerCons->link?>" type="video/mp4">
                                                            <source src="movie.ogg" type="video/ogg">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }else{
                                            ?>
                                            <div class="row d-flex align-items-center mt-5 text-img-box">
                                                <div class="col-lg-8 col-12">
                                                    <div class="text">
                                                        <h2>Consultations</h2>
                                                        <div>This section is under construction. Please check back later</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
                            <section>
                                <div class="">
                                    <div class="container">
                                        <?php
                                        $getSerProc = $db->get('contents', array('type'=>'about-service-procedure'), 'title, subtitle, image, description, label, link');
                                        if($getSerProc!=false){
                                            ?>
                                            <div class="">
                                                <h2><?php echo $getSerProc->title?></h2>
                                                <div class="row mt-3">
                                                    <?php
                                                    if($getSerProc->subtitle!=''){
                                                        ?>
                                                        <div class="col-lg-12">
                                                            <div class=" text-img-box p-4">
                                                                <div><?php echo $getSerProc->subtitle?></div>
                                                            </div> 
                                                        </div>
                                                        <?php
                                                    }
                                                    if($getSerProc->image!=''){
                                                        ?>
                                                        <div class="col-lg-12 mt-3">
                                                            <div class=" text-img-box p-4">
                                                                <div><?php echo $getSerProc->image?></div>
                                                            </div> 
                                                        </div>
                                                        <?php
                                                    }
                                                    if($getSerProc->description!=''){
                                                        ?>
                                                        <div class="col-lg-12 mt-3">
                                                            <div class=" text-img-box p-4">
                                                                <div><?php echo $getSerProc->description?></div>
                                                            </div> 
                                                        </div>
                                                        <?php
                                                    }
                                                    if($getSerProc->label!=''){
                                                        ?>
                                                        <div class="col-lg-12 mt-3">
                                                            <div class=" text-img-box p-4">
                                                                <div><?php echo $getSerProc->label?></div>
                                                            </div> 
                                                        </div>
                                                        <?php
                                                    }
                                                    if($getSerProc->link!=''){
                                                        ?>
                                                        <div class="col-lg-12 mt-3">
                                                            <div class=" text-img-box p-4">
                                                                <div><?php echo $getSerProc->link?></div>
                                                            </div> 
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                        }else{
                                            ?>
                                            <h2 class="mb-4">Pain Procedures</h2>
                                            <p>This section is under construction. Please check back later</p>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
                            <section>
                                <div class="container">
                                    <div  class="row">
					                    <h2 class="mb-4">Surgeries We Do</h2>
                                        <?php
                                        $getSurgeries = $db->get('[pages=p]', array('#join'=>'join about_surgeries as s on s.pageid=p.id', 'p.type'=>'service', '#srt'=>'p.id asc', '#all'=>1), 'p.heading, p.slug, s.shortdes');
                                        if(!empty($getSurgeries->data)){
                                            ?>
                                            <div class="grid-container">
                                                <?php
                                                foreach($getSurgeries->data as $sur){
                                                    ?>
                                                   
                                                        <div class="item">
                                                            <div class="text-img-box p-4 pb-5">
                                                                <h4 class="title-4 color-new">
                                                                    <?php echo $sur->heading?>
                                                                </h4>
                                                                <?php
                                                                if($sur->shortdes!=''){
                                                                    ?>
                                                                    <div class="service-inner-ul-wrp">
                                                                        <?php echo $sur->shortdes?>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                                <a href="<?php echo $sur->slug?>/" class="rounded-btn"><i class="bi bi-file-earmark-play-fill me-2"></i> Watch Video</a>
                                                                
                                                            </div>
                                                        </div>
                                                   
                                                    
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <?php
                                        }else{
                                            ?>
                                            <p></p>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
                            <section>
                                <div class="container">
                                    <div class="row d-flex align-items-center mt-5 text-img-box">
                                        <?php
                                        $getSerReco = $db->get('contents', array('type'=>'about-service-recovery'), 'title, description, image');
                                        if($getSerReco!=false){
                                            ?>
                                            <div class="col-lg-8 col-12">
                                                <div class="text">
                                                    <h2><?php echo $getSerReco->title?></h2>
                                                    <div><?php echo $getSerReco->description?></div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-12 p-0">
                                                <div class="img">
                                                    <img src="uploads/services/<?php echo $getSerReco->image?>" class="img-fluid" alt="<?php echo $getSerReco->title?>">
                                                </div>
                                            </div>
                                            <?php
                                        }else{
                                            ?>
                                            <div class="col-lg-12 col-12">
                                                <div class="text">
                                                    <h2>Rehabilitation and Recovery</h2>
                                                    <p>This section is under construction. Please check back later</p>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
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
$account->addfooterjs('services', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js'));
?>