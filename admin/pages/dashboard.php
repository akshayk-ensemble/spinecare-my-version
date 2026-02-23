<style type="text/css">
    .nav.nav-pills .nav-link{background-color: #ffffff;}
    .nav.nav-pills.nav-success .show > .nav-link, .nav.nav-pills.nav-success .nav-link:hover:not(.active) {background-color: #ffffff;}
</style>
<div class="row mt-5">
    <?php 
    if($admin->have_access('home', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="home/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#FFBF00;">
                <i class="ki-duotone ki-home fs-1 text-white"></i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    Home
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('about', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="about/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#1abc9c;">
                <i class="ki-duotone ki-user-tick fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    About
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('media', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="media/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#DE3163;">
                <i class="ki-duotone ki-picture fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    Media
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('faq', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="faq/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#9b59b6;">
                <i class="ki-duotone ki-message-question fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    FAQ
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('testimonial', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="testimonial/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#5d6d7e;">
                <i class="ki-duotone ki-messages fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                    <span class="path5"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    Testimonial
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('blog', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="blog/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#6495ED;">
                <i class="ki-duotone ki-tablet-book fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    Blog
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('subscription', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="subscription/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#FF7F50;">
                <i class="ki-duotone ki-people fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                    <span class="path5"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    Subscription
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    if($admin->have_access('appointment', $logged_user)){
    ?>
    <div class="col-md-3 mb-3">
        <a href="appointment/" class="card hover-elevate-up shadow-sm parent-hover">
            <div class="card-body d-flex align-items bg-gradient rounded" style="background:#40E0D0;">
                <i class="ki-duotone ki-pulse fs-1 text-white">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <span class="ms-3 fs-4 fw-bold text-white">
                    Appointment
                </span>
            </div>
        </a>
    </div>
    <?php 
    }
    ?>
</div>
<!--begin::Row-->

<?php 
$cnt = $db->get('appointments', array('pref_date'=>date('Y-m-d')), 'count("id") as cnt');
?>
<div class="col-xl-12">
    <!--begin::Table widget 14-->
    <div class="card card-flush h-md-100">
        <!--begin::Header-->
        <div class="card-header pt-7">
            <!--begin::Title-->
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bold text-gray-800 mb-3">Appointments</span>
                <span class="text-gray-400 mt-1 fw-semibold fs-5">Today <?php echo $cnt->cnt>0?'('.$cnt->cnt.')':''?></span>
            </h3>
            <!--end::Title-->
            <!--begin::Toolbar-->
            <div class="card-toolbar">
                <a href="appointment/" class="btn btn-sm btn-success">View all</a>
            </div>
            <!--end::Toolbar-->
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body pt-6">
            <!--begin::Table container-->
            <div class="table-responsive">
                <!--begin::Table-->
                <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                    <!--begin::Table head-->
                    <?php
                    $listings = $db->get("appointments", array('pref_date'=>date('Y-m-d'), '#srt'=>'id desc', '#all'=>'1', '#limit'=>15),'id, fname, lname, email, phone, appointment_details');
                    if(!empty($listings->data)){
                        ?>
                        <thead>
                            <tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
                                <th class="p-0 pb-3 min-w-175px">Name</th>
                                <th class="p-0 pb-3 min-w-100px">Contact</th>
                                <th class="p-0 pb-3 min-w-100px">Appointment Details</th>
                                <th class="p-0 pb-3 w-50px text-end">Action</th>
                            </tr>
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody>
                            <?php 
                            foreach($listings->data as $lst){ 
                                ?>
                                <tr>
                                    <td class="pe-0">
                                        <span class="text-gray-600 fw-bold fs-6"><?php echo $lst->fname.' '.$lst->lname?></span>
                                    </td>
                                    <td class="pe-0">
                                        <a href="mailto:<?php echo $lst->email?>" target="_blank" class="text-dark"><?php echo $lst->email?></a><br>
                                        <a href="tel:<?php echo $lst->phone?>" target="_blank" class="text-muted"><?php echo $lst->phone?></a>
                                    </td>
                                    <td class="pe-12">
                                        <?php echo $lst->appointment_details!=''?$lst->appointment_details:'-'?>
                                    </td>
                                    <td class="text-end">
                                        <a href="appointment/detail/<?php echo $lst->id?>/" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px">
                                            <i class="ki-duotone ki-black-right fs-2 text-gray-500"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                            }
                            ?>
                        </tbody>
                        <!--end::Table body-->
                        <?php
                    }else{
                        ?>
                        <tr>
                            <td colspan="5">No appointment for today...</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
            <!--end::Table-->
        </div>
        <!--end: Card Body-->
    </div>
    <!--end::Table widget 14-->
</div>