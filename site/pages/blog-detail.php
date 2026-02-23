<?php
$blog = $db->get('[pages=p]', array('#join'=>'join blog as b on b.pageid=p.id', 'p.slug'=>$route->page), 'p.heading, b.*');
if($blog == false){
    $site->redirect();
}
?>
<!--- Header Section : Start -->
<section class="hero">
    <?php include("includes/header.php");?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1><?php echo $blog->heading?></h1>
            </div>
        </div>
    </div>
</section>
<!--- Header Section : End -->

<!---  Blog Detail Section : Start -->
<section class="about-inner top-btm-space">
    <div class="container">
        <div class="row">
            <!-- Blog Section : Start -->
            <!--<h2 class="mb-4"><?php //echo $blog->heading?></h2>-->
            <div class="col-lg-8">
                <div class="blog-box">
                    <div>
                        <img src="uploads/blogs/<?php echo $blog->image?>" class="img-fluid">
                    </div>
                    <h4 class="mt-3"><?php echo date('M d, Y', strtotime($blog->date))?></h4>
                    <!--<h3><?php //echo $blog->heading?></h3>-->
                    <div>
                        <?php echo htmlspecialchars_decode($blog->description)?>
                        
                        <!-- Share with Social Media Plugin : Start -->
                        <div class="sharethis-inline-share-buttons"></div>
                        <!-- Share with Social Media Plugin : End -->
                        
                    </div>
                </div>
            </div>
            <!-- Blog Section : End -->
            <!-- Sidebar Section : Start -->
            <div class="col-lg-4">
                <!-- Latest Blog Section : Start -->
                <?php
                $latestBlog = $db->get('[pages=p]', array('#join'=>'join blog as b on b.pageid=p.id', 'p.type'=>'blog', '#all'=>1, '#srt'=>'p.id desc', '#limit'=>5), 'p.slug, p.heading');
                if(!empty($latestBlog->data)){
                    ?>
                    <div class="blog-post-box"> 
                        <h3>Recent Posts</h3>
                        <ul>
                            <?php
                            foreach($latestBlog->data as $latblg){
                                ?>
                                <li>
                                 <i class="fa fa-caret-right me-1" aria-hidden="true"></i><a href="<?php echo $latblg->slug?>/"><?php echo $latblg->heading?></a>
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
                            <i class="fa fa-caret-right me-1" aria-hidden="true"></i> <a href="<?php //echo $blog->type=='patient'?'patient-education':'physician'?>/?tab=blogs">All</a>
                            </li>-->
                            <?php
                            foreach($blogCategory->data as $blgcat){
                                ?>
                                <li>
                                <i class="fa fa-caret-right me-1" aria-hidden="true"></i> <a href="<?php echo $blog->type=='patient'?'patient-education':'physician'?>/?tab=blogs&cat=<?php echo $blgcat->slug?>"><?php echo $blgcat->category?></a>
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
<!---  Blog Detail Section : End -->