<?php
$gallery = $db->get('[pages=p]', array('#join'=>'join media as m on m.pageid=p.id', 'p.slug'=>$route->page), 'p.id, p.heading, m.description');
if($gallery == false){
    $site->redirect();
}
$galImages = $db->get('media_gallery_images', array('pageid'=>$gallery->id, '#all'=>1, '#srt'=>'id desc'));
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
                <h1><?php echo $gallery->heading?></h1>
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
						<div class="row d-flex px-4 py-4"> 
							<!--<h2><?php //echo $gallery->heading?></h2>-->
							<div><?php echo $gallery->description?></div>
							<?php
							if(!empty($galImages->data)){
								foreach($galImages->data as $img){
									?>
									<div class="col-12 col-md-4 p-3">
										<div class="lightbox_img_wrap">
											<img class="lightbox-enabled" src="uploads/gallery-images/<?php echo $img->image?>" data-imgsrc="uploads/gallery-images/<?php echo $img->image?>">
										</div>  
									</div>
									<?php
								}
							}
							?>
      					</div>
   					</div>

   					<section class="lightbox-container">
  						<span class="material-symbols-outlined material-icons lightbox-btn left" id="left">
							<i class="fa fa-angle-left" aria-hidden="true"></i>
						</span>
  						<span class="material-symbols-outlined material-icons lightbox-btn right" id="right">
							<i class="fa fa-angle-right" aria-hidden="true"></i>
						</span>
						<span id="close" class="close material-icons material-symbols-outlined">
							<i class="fa fa-times-circle" aria-hidden="true"></i>
						</span>
  						<div class="lightbox-image-wrapper">
  							<img alt="lightboximage" class="lightbox-image">
  						</div>
					</section>

					<!--slider start-->
					<?php include('includes/media/slider.php')?>
                    <!--slider end-->

                    <div class="d-flex justify-content-center align-items-center mt-4">
				     	<a href="media/" class="rounded-btn py-1 ms-2 mb-4 " ><i class="fa fa-angle-left me-3" style="top:2px;"></i>Back</a>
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