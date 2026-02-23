<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';

$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$category = isset($_GET['cat'])?$_GET['cat']:'';
$urlStr = '';
$limit = 10;
?>
<!--OwlCarousel-->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css'>
<!--OwlCarousel-->
<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Physicians</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner physicians-div">
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/blog-one-hover.svg" alt="">
                                    Blog For Physicians
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/spine-one-hover.svg" alt="">
                                    Spine MCQ
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/video-hover.svg" alt="">
                                    Video Presentation
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/testi-hover.svg" alt="">
                                    Physician Testimonials
                                </div>
                            </span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="container scroller" >
        <div class="row">
            <div class="">
                <div class="about-content">
                    <div id="about_content">
                        <section id="grid_wrapper" class="init">
                            <card >
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/blog-one.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/blog-one-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Blog For Physicians</h2>
                                            <p>Informative blog for physicians sharing insights, research, and best practices...</p>
                                            <span class="btn" id="blogs">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/spine-one.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/spine-one-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Spine MCQ</h2>
                                            <p>Engaging spine MCQs for assessing knowledge and enhancing clinical skills...</p>
                                            <span class="btn" id="spine-mcq">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/video.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/video-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Video Presentation</h2>
                                            <p>Engaging video presentation for effective content communication...</p>
                                            <span class="btn" id="video-presentation">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/testi.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/testi-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Physician Testimonials</h2>
                                            <p>Physician testimonials sharing experiences, expertise, and patient care insights...</p>
                                            <span class="btn" id="testimonial">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <section>
                                <div class="container">
                                    <div class="row">
                                        <h2 class="mb-4">Blog</h2>
                                        <!-- Blog Section : Start -->
                                        <div class="col-lg-8">
                                            <?php
                                            $blogData = array('#join'=>'join blog as b on b.pageid=p.id', 'p.type'=>'blog', 'b.type'=>'physician', '#all'=>1, '#srt'=>'p.id desc', '#limit'=>$limit, '#page'=>$page);
                                            if($category!=''){
                                                $getCat = $db->get('blogcategories', array('slug'=>$category));
                                                $blogData['#cus'] = 'p.id in (select pageid from blogaddcate where catid='.$getCat->id.')' ; 
                                            }
                                            $getBlog = $db->get('[pages=p]', $blogData, 'p.slug, p.heading, b.date, b.description, b.image');
                                            if(!empty($getBlog->data)){
                                                foreach($getBlog->data as $i=>$blg){
                                                    ?>
                                                    <div class="blog-box <?php echo $i!=0?'mt-4':''?>"> 
                                                        <div>
                                                            <img src="uploads/blogs/<?php echo $blg->image?>" class="img-fluid">
                                                        </div>
                                                        <h4 class="mt-3"><?php echo date('M d, Y', strtotime($blg->date))?></h4>
                                                        <h3><?php echo $blg->heading?></h3>
                                                        <div><?php echo $site->more($blg->description, 280)?></div>
                                                        <div class="mt-3">
                                                            <a href="<?php echo $blg->slug?>/" class="rounded-btn">Read More</a>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            }else{
                                                ?>
                                                <div class="blog-box">Nothing to show....</div>
                                                <?php
                                            }
                                            ?>
                                            <!-- Pagination Section : Start -->
                                            <div class="col-lg-12 d-flex align-items-center justify-content-center mt-5">
                                                <div class="pagination">
                                                    <?php 
                                                    $site->pagination(array('total'=>$getBlog->pages, 'current'=>$page, 'link'=>'physician/?pgn=%s&tab=blogs&cat='.$category, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'page-link', 'liclass'=>'page-item'));
                                                    ?>
                                                </div>
                                            </div>
                                            <!-- Pagination Section : End -->
                                        </div>
                                        <!-- Blog Section : End -->

                                        <!-- Sidebar Section : Start -->
                                        <div class="col-lg-4">
                                            <!-- Latest Blog Section : Start -->
                                            <?php
                                            $latestBlog = $db->get('[pages=p]', array('#join'=>'join blog as b on b.pageid=p.id', 'p.type'=>'blog', 'b.type'=>'physician', '#all'=>1, '#srt'=>'p.id desc', '#limit'=>5), 'p.slug, p.heading');
                                            if(!empty($latestBlog->data)){
                                                ?>
                                                <div class="blog-post-box "> 
                                                    <h3>Recent Posts</h3>
                                                    <ul>
                                                        <?php
                                                        foreach($latestBlog->data as $latblg){
                                                            ?>
                                                            <li><i class="fa fa-caret-right" aria-hidden="true"></i>
                                                                <a href="<?php echo $latblg->slug?>/"><?php echo $latblg->heading?></a>
                                                            </li>
                                                            <?php
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <!-- Latest Blog Section : End -->

                                            <!-- Blog Category Section : Start -->
                                            <?php
                                            $blogCategory = $db->get('blogcategories', array('#all'=>1, '#srt'=>'category asc'), 'slug, category');
                                            if(!empty($blogCategory->data)){
                                                ?>
                                                <div class="blog-post-box mt-3"> 
                                                    <h3>Blog Categories</h3>
                                                    <ul>
                                                        <!--<li>
                                                        <i class="fa fa-caret-right me-1" aria-hidden="true"></i><a href="physician/?tab=blogs">All</a>
                                                        </li>-->
                                                        <?php
                                                        foreach($blogCategory->data as $blgcat){
                                                            ?>
                                                            <li>
                                                            <i class="fa fa-caret-right me-1" aria-hidden="true"></i><a href="physician/?tab=blogs&cat=<?php echo $blgcat->slug?>"><?php echo $blgcat->category?></a>
                                                            </li>
                                                            <?php
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <!-- Blog Category Section : End -->
                                        </div>
                                        <!-- Sidebar Section : End -->
                                    </div>
                                </div>
                            </section>
                            <!--- Blog Section : End -->
                            <!--- Spine MCQ Section : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <h2>Spine MCQ</h2>
                                            <p>This page is under construction. Please check back later</p> 
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Spine MCQ Section : End -->
                            <!--- Video Presentation Section : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <h2>Video Presentation</h2>
                                            <div class="row h-100 d-flex ">
                                                <div class="col-lg-6 mt-5 mx-auto">
                                                    <video width="100%" height="350" controls>
                                                        <source src="<?php echo $assetUrl?>images/video.mp4" type="video/mp4">
                                                        <source src="movie.ogg" type="video/ogg">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--- Video Presentation Section : End -->
                            <!--- Patient Testimonial : Start -->
                            <section class="testimonials-sec">
                                <div class="container">
                                    <div class="row text-center">
                                        <h2 class="mb-5">Physician Testimonials</h2>
                                        <?php
                                        $getTestimonial = $db->get('testimonial', array('type'=>'physician', '#all'=>1, '#srt'=>'id desc'), 'name, description, designation');
                                        if(!empty($getTestimonial->data)){
                                            foreach($getTestimonial->data as $testi){
                                                ?>
                                                <div class="col-lg-4 mt-3">
                                                    <div class="testi-box">
                                                        <div class="round"><i class="fa fa-quote-right"></i></div>
                                                        <P class="mt-3"><?php echo $testi->description?></p>
                                                        <h5><?php echo $testi->name?></h5>
                                                        <p class="text-dark"><?php echo $testi->designation?></p>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <div class="mt-0">
                                                <a href="testimonial/?tab=physician" class="rounded-btn">View More <i class="bi bi-arrow-right-short"></i></a>
                                            </div>
                                            <?php
                                        }else{
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
                            <!--- Patient Testimonial : Start -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var activeTab = '<?php echo $activeTab?>';
</script>

<?php 
$account->addfooterjs('physician', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', $assetUrl.'js/testimonial.js'));
?> 