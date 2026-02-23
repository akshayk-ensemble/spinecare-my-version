<?php
$getPhysician = $db->get('contents', array('type'=>'about-meet-doctor'), 'title, subtitle, image, label');
if($getPhysician!=false){
    ?>
    <div class="img">
        <img src="uploads/about/<?php echo $getPhysician->image?>" alt="<?php echo $getDrBio->title?>" class="img-fluid">
        <div class="text-center">
            <h4 class="d-inline mb-0" style="font-size: 18px;"><?php echo $getPhysician->title; ?></h4>,
            <span class="d-inline"><?php echo $getPhysician->subtitle; ?></span>
        </div>
        <div class="orange-clr text-center"><?php echo $getPhysician->label?></div>
        <div class="text-center">NPI Number: 1962711937</div>
    </div>
    <?php
}
?>