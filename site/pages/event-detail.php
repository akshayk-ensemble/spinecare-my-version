<?php
$event = $db->get('[pages=p]', array('#join'=>'join media as m on m.pageid=p.id', 'p.slug'=>$route->page), 'p.heading, m.*');
if($event == false){
    $site->redirect();
}
?>

<!--OwlCarousel-->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css'>
<!--OwlCarousel-->

<!--- Header Section : Start -->
<section class="hero">
    <?php include("includes/header.php");?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1><?php echo $event->heading?></h1>
            </div>
        </div>
    </div>
</section>
<!--- Header Section : End -->

<section class="about-inner about-div" >
	<div class="top-nav">
		<div class="container">
			<div class="row mt-5">
                <div class="col-lg-8">

   		 			<div class="media-wrp mt-4 mb-3">
    					<!-- Portfolio Gallery Grid -->
    					<div class="row px-4 py-4 ">
							<?php
							if($event->image!=''){
								?>
								<div class="col-lg-12 mb-3">
									<div>
										<img src="uploads/media/<?php echo $event->image?>" class="img-fluid">
									</div>
								</div>
								<?php
							}
							?>

							<div class="col-lg-12">
								<!--<h3 class="mt-4"><?php //echo $event->heading?></h3>-->
								<div><?php echo $event->description?></div>
							</div>
    					</div>
    				</div>

					<!--slider start-->
                    <?php include('includes/media/slider.php')?>
                    <!--slider end-->

					<div class="d-flex justify-content-center align-items-center mt-4">
				     	<a href="media/" class="rounded-btn py-1 ms-2 mb-4"><i class="fa fa-angle-left me-3" style="top:2px;"></i>Back</a>
				   </div>

                </div>

				<?php include('includes/media/sidebar.php')?>

			</div>
		</div>
	</div>
</section>

<?php 
$account->addfooterjs($route->page, array('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', $assetUrl.'js/media.js'));
?>