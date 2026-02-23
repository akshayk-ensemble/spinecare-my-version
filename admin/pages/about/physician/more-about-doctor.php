<?php
$v3 = isset($_GET['v3'])?$site->str2url($_GET['v3']):'biography';
?>
<style>
    .sticky-div {
        position: sticky;
        top: 90px;
    }
    .link-wrp-div ul {
        list-style: none;
        padding-left: 0px;
    }
    .link-wrp-div ul li {
        display: inline;
    }
    .link-wrp-div ul li a {
        background-color: #f3f6f9;
        color: #3F4254;
        border-radius: 10px;
        padding: 8px 20px;
        width: 100%;
        display: block;
        margin-bottom: 10px;
        border: 1px solid #50cd89;
    }
    .link-wrp-div .active {
        color: #ffffff;
        background-color: #50cd89;
    }
    .link-wrp-div ul li a:hover {
        color: #50cd89;
    }
    .link-wrp-div .active:hover {
        color: #ffffff;
        background-color: #50cd89;
    }
</style>
<div class="card shadow-sm mb-5">
    <?php include('operation.php');?>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <div class="card sticky-div">
                    <div class="card-body p-1-9 p-xl-5">
                        <div class="link-wrp-div mt-5 d-print-none">
                            <ul>
                                <li>
                                    <a class="nav-link d-flex align-items-center <?php echo $v3=='biography'?'active':''?>" href="about/physician/more-about-doctor/">
                                        Biography
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link d-flex align-items-center <?php echo $v3=='education'?'active':''?>" href="about/physician/more-about-doctor/education/">
                                        Education
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link d-flex align-items-center <?php echo $v3=='publication'?'active':''?>" href="about/physician/more-about-doctor/publication/">
                                    Publication
                                    </a>
                                </li>
                                <!--<li>
                                    <a class="nav-link d-flex align-items-center <?php //echo $v3=='endorsement'?'active':''?>" href="about/physician/more-about-doctor/endorsement/">
                                        Endorsement
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-link d-flex align-items-center <?php //echo $v3=='membership'?'active':''?>" href="about/physician/more-about-doctor/membership/">
                                        Membership
                                    </a>
                                </li>-->
                                <!--<li>
                                    <a class="nav-link d-flex align-items-center <?php //echo $v3=='media'?'active':''?>" href="about/physician/more-about-doctor/media/">
                                        Media
                                    </a>
                                </li>-->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <?php 
                $file = 'more/'.$v3.'.php';
                if(file_exists($site->admindir.'about/physician/'.$file)){
                    include($file);
                }else{
                    $site->redirect($site->adminurl.'404/');
                }
                ?>
            </div>
        </div>
    </div>
</div>