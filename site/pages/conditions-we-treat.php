<?php
$condition = $db->get('[pages=p]', array('#join'=>'join service_condition as s on s.pageid=p.id', 'p.slug'=>$route->page), 'p.heading, s.*');
if($condition == false){
    $site->redirect();
}
?>
<!--- Header Section : Start -->
<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1><?php echo $condition->video_title?></h1>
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
            if($condition->video!=''){
                ?>
                <div class="col-lg-8 mx-auto">
                    <iframe loading="lazy" src="<?php echo $condition->video?>" style="width:100%; max-width:100%; aspect-ratio:16/9; " allow="autoplay; encrypted-media; picture-in-picture; fullscreen; clipboard-write;" allowfullscreen frameborder="0"></iframe>
                </div>
                <?php
            }
            if($condition->description!=''){
                ?>
                <div class="col-lg-12 mt-4">
                    <div><?php echo $condition->description?></div>
                </div>
                <?php
            }
            ?>
            <div class="d-flex justify-content-center align-items-center">
                <a href="services/?tab=conditions-we-treat"class="rounded-btn">Go Back</a>
            </div>
        </div>
    </div>
</section>
<!--- Surgery Video Section : End -->