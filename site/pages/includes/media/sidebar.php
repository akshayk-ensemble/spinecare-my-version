<div class="col-lg-4 col-md-12 col-sm-12  px-3 ps-lg-5">
    <div class="row mt-5 mt-lg-0">
        <a href="<?php echo $assetUrl?>files/trifold_brochure_with_content.pdf" class="download-btn" target="_blank">E Brochure <i><img src="<?php echo $assetUrl?>images/icns/download-icn.svg"></i></a>

        <!-- Patient testi start-->
        <?php
        $patientTesti = $db->get('testimonial', array('type'=>'patient', '#all'=>1, '#srt'=>'id desc', '#limit'=>3), 'name, description');
        if(!empty($patientTesti->data)){
            ?>
            <div class="testimonials-box mt-4">
                <div class="hd">
                    <h3>Patient Testimonial</h3>
                </div>
                <div class="body">
                    <div class="testimonials-container">
                        <div class="testimonials-carousel owl-carousel owl-centered">
                            <?php
                            foreach($patientTesti->data as $pat){
                                ?>
                                <div class="item">  
                                         
                                    <div class="testimonial"><?php echo $pat->description?></div>
                                    <h6 class="text-center"><?php echo $pat->name?></h6>

                                    <div class="profile">
                          
                          <div class="information d-flex justify-content-center align-items-center">
                            
                           
                           
                          </div>
                        </div>
                                   
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="h-100 d-flex justify-content-center align-items-center">
                        <a href="testimonial/?tab=patient" class="rounded-btn-sml ">View More</a>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
        <!-- Patient testi end-->

        <!-- Physician  testi start-->
        <?php
        $physicianTesti = $db->get('testimonial', array('type'=>'physician', '#all'=>1, '#srt'=>'id desc', '#limit'=>3), 'name, description');
        if(!empty($physicianTesti->data)){
            ?>
            <div class="testimonials-box mt-4">
                <div class="hd">
                    <h3>Physician Testimonial</h3>
                </div>
                <div class="body">
                    <div class="testimonials-container">
                        <div class="testimonials-carousel-two owl-carousel owl-centered">
                            <?php
                            foreach($physicianTesti->data as $phy){
                                ?>
                                <div class="item">            
                                    <div class="testimonial"><?php echo $phy->description?></div>
                                    <h6 class="text-center"><?php echo $phy->name?></h6>
                                    <p class="mb-0">Designation</p>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="h-100 d-flex justify-content-center align-items-center">
                        <a href="testimonial/?tab=physician" class="rounded-btn-sml py-1">View More</a>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
        <!-- Physician  testi end-->

        <div class="follow-box mt-4">
            <h3>Follow us</h3>
            <ul>
                <?php
                if($options->fb!=''){
                    ?>
                    <li>
                        <a href="<?php echo $options->fb?>" target="_blank"><i><img src="<?php echo $assetUrl?>images/icns/fb.png"></i></a>
                    </li>
                    <?php
                }
                if($options->instagram!=''){
                    ?>
                    <li>
                        <a href="<?php echo $options->instagram?>" target="_blank"><i><img src="<?php echo $assetUrl?>images/icns/insta.png"></i></a>
                    </li>
                    <?php
                }
                if($options->twitter!=''){
                    ?>
                    <li>
                        <a href="<?php echo $options->twitter?>"  target="_blank" ><i><img src="<?php echo $assetUrl?>images/icns/twiter.png"></i></a>
                    </li>
                    <?php
                }
                if($options->linkedin!=''){
                    ?>
                    <li>
                        <a href="<?php echo $options->linkedin?>"><i><img src="<?php echo $assetUrl?>images/icns/linked-in.png"></i></a>
                    </li>
                    <?php
                }
                ?>
            </ul>
        </div>
    </div>
</div>