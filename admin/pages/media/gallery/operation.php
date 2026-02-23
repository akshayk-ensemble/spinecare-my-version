<div class="card-header"> 
    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
        <!--begin::Nav item-->
        <li class="nav-item">
            <a href="media/gallery/modify/<?php echo $id?>/" class="nav-link <?php echo $is_new?'disabled':''?> text-active-primary py-5 me-6 <?php echo $v1=='modify'?'active':''?>"> 
                <span class="nav-text font-size-lg">Gallery Details</span>
            </a>
        </li>
        <!--end::Nav item-->
        <!--begin::Nav item-->
        <li class="nav-item">
            <a href="media/gallery/images/<?php echo $id?>/" class="nav-link <?php echo $is_new?'disabled':''?> text-active-primary py-5 me-6 <?php echo $v1=='images'?'active':''?>">
                <span class="nav-text font-size-lg">Gallery Images</span>
            </a>
        </li>
        <!--end::Nav item-->
    </ul>
    <div class="card-toolbar">
        <?php 
        echo '<a href="media/gallery/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
        if(!$is_new){
            echo '<a href="media/gallery/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"> </i> Add New Gallery</a>';
        }
        ?>
    </div>
</div>