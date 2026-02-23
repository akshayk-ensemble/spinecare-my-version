<?php
$downloadTit = isset($_GET['type'])?$site->esc($_GET['type']):'';
if($downloadTit!=''){
	switch($downloadTit){
		case 'surgery':
			$lbl = 'Surgery Handbook';
			$lnk = 'spine_surgery_procedure_education_handbook.pdf';
			break;
		case 'injection':
			$lbl = 'Injection Handbook';
			$lnk = 'guide-to-spine-injection-procedures.pdf';
			break;
		default:
			$lbl = '';
			$lnk = '';
			break;
	}
}
?>
<section class="hero mb-5">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Thank You</h1>
            </div>
        </div>
    </div>
</section>

<section class="meet-doctor-sec" data-aos="fade-up" data-aos-duration="3000">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 mx-auto">
				<div class="h-100 d-flex justify-content-center align-items-center">
                  <img src="<?php echo $assetUrl?>images/inner-pages/thank-you.jpg" class="img-fluid">
                </div>
            </div>
			<?php
			if($downloadTit!=''){
				?>
				<div class="col-lg-12 text-center">
					<h5 class="mb-5">
						Your details has been successfully submitted.<br>
						You can download the <?php echo $lbl?> using the below link.
					</h5>
					<div>
						<a class="rounded-btn" href="<?php echo $assetUrl?>files/<?php echo $lnk?>" target="_blank">Download <?php echo $lbl?></a>
					</div>
				</div>
				<?php
			}else{
				?>
				<div class="col-lg-12 text-center">
					<h5 class="text-center mt-2 mb-4">Your message has been sent successfully. We will get back to you soon.</h5>
					<div>
						<a class="rounded-btn" href="<?php echo $site->domain?>">Back to Home</a>
					</div>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</section>