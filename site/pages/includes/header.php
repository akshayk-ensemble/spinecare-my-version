<div class="top-hd" id="header">
    <div class="container">
        <div class="row">
            <!--- Desktop Menu : Start --->
            <div class="h-100 d-flex flex-column flex-lg-row flex-md-row justify-content-between  align-items-center mob-none">
                <div class="logo" id="logo">
                    <a href="<?php echo $site->domain?>"><img src="assests/images/logo.png" class="img-fluid"></a>
                </div>
                <div class="h-100 d-flex justify-content-start align-items-center mob-none">
                    <?php
                    if($route->page != 'home'){
                        ?>
                        <div class="me-3">
                            <a href="<?php echo $site->domain?>"><img src="<?php echo $assetUrl?>images/icns/home-icn.svg"></a>
                        </div>
                        <?php
                    }
                    ?>

                    <div class="h-100 d-flex justify-content-start align-items-center">
                        
                        <?php
                        if($options->discphone!=''){
                            ?>
                            <a target="_blank" href="tel:+1<?php echo  str_replace('-', '', $options->discphone)?>">
                                <div class="phone-box h-100 d-flex justify-content-start align-items-center ">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span><i class="bi bi-telephone-fill me-2"></i><?php echo $options->discphone?>  (DISC)</span>
                                    </div>
                                </div>
                            </a>
                            <?php
                        }
                        if($options->spinephone!=''){
                            ?>
                            <a href="tel:+1<?php echo  str_replace('-', '', $options->spinephone)?>" class="ms-2">
                                <div class="phone-box h-100 d-flex justify-content-start align-items-center ms-2">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span><i class="bi bi-telephone-fill me-2"></i><?php echo $options->spinephone?>  (SPINE)</span>
                                    </div>
                                </div>
                            </a>
                            <?php
                        }
                        if($options->whatsapp!=''){
                            ?>
                            <a href="https://api.whatsapp.com/send?phone=+1<?php echo $options->whatsapp?>&text=Hi, I would like to make an appointment." class="ms-2">
                                <div class="phone-box h-100 d-flex justify-content-start align-items-center ms-2">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="bi bi-whatsapp"></i>
                                    </div>
                                </div>
                            </a>
                            <?php
                        }
                        if($options->msgphone!=''){
                            ?>
                            <a href="sms:+1<?php echo $options->msgphone?>?body=Hi, I would like to make an appointment." class="ms-2">
                                <div class="phone-box h-100 d-flex justify-content-start align-items-center ms-2">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="bi bi-envelope-fill"></i>
                                    </div>
                                </div>
                            </a>
                            <?php
                        }
                        if($options->fax!=''){
                            ?>
                            <a href="fax: <?php echo $options->fax?>" class="ms-2" target="_blank">
                                <div class="phone-box h-100 d-flex justify-content-start align-items-center ms-2">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="bi bi-printer-fill"></i>
                                    </div>
                                </div>
                            </a>
                            <?php
                        }
                        ?>  
                    </div>
                </div>
            </div>
            <!--- Desktop Menu : End --->
            <!--- Mobile Menu : Start --->
            <div class="h-100 mob-icn-wrp d-flex flex-row  justify-content-between  align-items-center desktop-none">
                <div class="logo" id="logo">
                    <a href="<?php echo $site->domain?>"><img src="assests/images/logo.png" class="img-fluid"></a>
                </div>
                <div class=" h-100 d-flex justify-content-start align-items-center gap-3">
                    <?php
                    if($route->page != 'home'){
                        ?>
                        <a href="<?php echo $site->domain?>"><img src="<?php echo $assetUrl?>images/icns/home-icn.svg"></a>
                        <?php
                    }
                    
                    if($options->discphone!=''){
                        ?>
                        <a href="tel:+1<?php echo $options->discphone?>"><i class="bi bi-telephone-fill"></i></a>
                        <?php
                    }
                    if($options->whatsapp!=''){
                        ?>
                        <a href="https://api.whatsapp.com/send?phone=+1<?php echo $options->whatsapp?>&text=Hi, I would like to make an appointment.">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <?php
                    }
                    if($options->msgphone!=''){
                        ?>
                        <a href="sms:+1<?php echo $options->msgphone?>?body=Hi, I would like to make an appointment."><i class="bi bi-envelope-fill"></i></a>
                        <?php
                    }
                    if($options->fax!=''){
                        ?>
                        <a href="fax: <?php echo $options->fax?>" target="_blank"><i class="bi bi-printer-fill"></i></a>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <!--- Mobile Menu : End --->
        </div>
    </div>
</div>

