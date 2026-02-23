<?php

$limit = 10;
?>
<!--OwlCarousel-->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css'>
<!--OwlCarousel-->

<style>
    .load-btn{background-color: #0A1E44;}
    .load-btn:hover{background-color: #FF7537;}
    .media-div .column {border-bottom: 1px #dee2e6 solid;}
    .media-div .column:last-child {border-bottom: none;}
</style>

<!--- Header Section : Start -->
<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Media</h1>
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
                    <!--slider start-->
                    <?php include('includes/media/slider.php')?>
                    <!--slider end-->

                    <div class="media-wrp mt-4">
                        <!-- Tab Section : Start -->
                        <div id="myBtnContainer" class="wrp-hd-box">
                            <button class="btn active" onclick="filterSelection('all')"> All</button>
                            <button class="btn" onclick="filterSelection('event')"> Events</button>
                            <button class="btn" onclick="filterSelection('gallery')"> Gallery</button>
                            <button class="btn" onclick="filterSelection('article')"> Articles</button>
                        </div>
                        <!-- Tab Section : End -->

                        <!-- Media Section : Start -->
                        <div id="mediacontent" class="media-div"></div>

                        <div id="pageloader" class="text-center" style="display:none;">
                            <div class="spinner-border" role="status" style="width:100px;height:100px;color:#FF7537;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <input type="hidden" id="typeVal" value="all">
                            <a href="javascript:;" class="rounded-btn load-btn py-1 px-3 mt-3" id="load-more-btn">Load More</a>
                        </div>
                        <!-- Media Section : End-->
                    </div>
                </div>

                <?php include('includes/media/sidebar.php')?>
                
			</div>
		</div>
	</div>	
</section>

<?php 
$account->addfooterjs('media', array('https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', $assetUrl.'js/media.js?v=0.001'));
?>