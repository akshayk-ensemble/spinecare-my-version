<?php
$service = $db->get('[pages=p]', array('#join'=>'join about_surgeries as s on s.pageid=p.id', 'p.slug'=>$route->page), 'p.heading, s.*');
if($service == false){
    $site->redirect();
}
?>
<!--- Header Section : Start -->
<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1><?php echo $service->heading?></h1>
            </div>
        </div>
    </div>
</section>
<!--- Header Section : End -->

<!--- Surgery Video Section : Start -->
<section class="we-do-sec service-div">
    <div class="container">
        <div class="row">
            <?php
            if($service->video!=''){
                ?>
                <div class="col-lg-8 mx-auto">
                    <iframe loading="lazy" src="<?php echo $service->video?>" style="width:100%; max-width:100%; aspect-ratio:16/9; " allow="autoplay; encrypted-media; picture-in-picture; fullscreen; clipboard-write;" allowfullscreen frameborder="0"></iframe>
                </div>
                <?php
            }
            if($service->description!=''){
                ?>
                <div class="col-lg-12 mt-4">
                    <div><?php echo $service->description?></div>
                </div>
                <?php
            }
            ?>
            <div class="d-flex justify-content-center align-items-center">
                <a href="services/?tab=surgeries-we-do"class="rounded-btn">Go Back</a>
            </div>
        </div>
    </div>
</section>
<!--- Surgery Video Section : End -->