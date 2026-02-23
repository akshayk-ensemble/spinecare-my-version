<?php 
$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$kw = isset($_GET['kw'])?$site->esc($_GET['kw']):'';
$dt = isset($_GET['dt'])?$site->esc($_GET['dt']):'';

if($dt!=''){
    $getdte = explode(" -", $dt);
    $strtdte = date('Y-m-d', strtotime($getdte[0]));
    $enddte = date("Y-m-d", strtotime($getdte[1]));
}

if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('appointments', array('id'=>$id));    
        $site->msg('Appointment Successfully Deleted.', 'success');
    }
    $site->redirect();
}

$urlStr = '';
$limit = 20;
$data = array('#all'=>1, '#srt'=>'created_at desc', '#cus'=>'1', '#limit'=>$limit, '#page'=>$page);
if($kw!=''){
    $data['#cus'].= " and (`email` like '%$kw%') ";
    $urlStr.='&kw='.$kw;
}  
if($dt!=''){
    if($strtdte!='' && $enddte!=''){
        $data['#cus'].= ' and `created_at` >= "'.date('Y-m-d 00:00:00', strtotime($strtdte)).'" and  `created_at` <= "'.date('Y-m-d 23:59:59', strtotime($enddte)).'"';
    }
    $urlStr= '&dt='.$dt;
}
$getAppointments = $db->get('appointments', $data, ' id, fname, lname, email, phone, inq_type, created_at, cntry_code'); 
?>
<div class="card mb-5 mb-xl-8">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Appointments <?php echo !empty($getAppointments->data)&&$getAppointments->total>0?'('.$getAppointments->total.')':''?></span>
        </h3>
    </div>
    <div class="card-body">
        <div class="row mb-8">
            <div class="col-md-12">
                <!--begin::Search Form-->
                <form class="align-items-center" method="GET" action="">
                    <div class="d-inline-block me-2 mb-3">
                        <div class="input-group input-group-sm input-group-solid w-250px ">
                            <input type="text" class="form-control" name="kw" id="kw" value="<?php echo $kw!=''?$kw:''?>" placeholder="Search..." />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-inline-block me-2 mb-3">
                        <div class="input-group input-group-sm input-group-solid w-250px ">
                            <input type="text" class="form-control" id="kt_daterangepicker" name="dt" value="<?php echo $dt!=''?$dt:''?>" placeholder="Appointment Date" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="d-inline-block mb-3">
                        <button class="btn btn-sm btn-primary me-2">Find</button>
                        <a href="appointment/" class="text-primary">Clear All</a>
                    </div>
                </form>
                <!--end::Search Form-->
            </div>
        </div>
        <!--begin: Datatable-->
        <div class="table-responsive mb-8">
            <!--begin::Table-->
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                <?php     
                if(!empty($getAppointments->data)){
                    ?>
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Date Added</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Inquiry Type</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($getAppointments->data as $app){
                            $countryCode = $account->getCountryDetails($app->cntry_code, $account->getCountryCode());
                            ?>
                            <tr>
                                <td>
                                    <?php echo date('d-m-Y', strtotime($app->created_at))?><br>
                                    <span class="text-muted"><?php echo date('h:i A', strtotime($app->created_at))?></span>
                                </td>
                                <td><?php echo $app->fname.' '.$app->lname?></td>
                                <td>
                                    <a href="mailto:<?php echo $app->email?>" target="_blank" class="text-dark"><?php echo $app->email?></a><br>
                                    <a href="tel:<?php echo !empty($countryCode)?$countryCode['code'].$app->phone:$app->phone?>" target="_blank"  class="text-dark"><?php echo !empty($countryCode)?$countryCode['code'].' '.$app->phone:$app->phone?></a>
                                </td>
                                <td><?php echo $app->inq_type?></td>
                                <td class="text-end">
                                    <a href="appointment/detail/<?php echo $app->id?>/" class="btn btn-icon btn-bg-light btn-active-color-info btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View Details" data-bs-original-title="View Details" data-kt-initialized="1">
                                        <i class="ki-duotone ki-eye fs-3 text-info">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </a>
                                    <a href="appointment/?delete=<?php echo $app->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
                                        <i class="ki-duotone ki-trash fs-3 text-danger">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                        }
                        ?> 
                    </tbody>
                    <?php
                }else{
                    ?>
                    <tr>
                        <td colspan="5"><div><strong>No subscription added..</strong></div></td>
                    </tr>
                    <?php
                }
                ?>
            </table>
            <!--end: Datatable-->
        </div> 
        <div class="text-center">
            <?php 
            $site->pagination(array('total'=>$getAppointments->pages, 'current'=>$page, 'link'=>'appointment/?pgn=%s'.$urlStr, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'btn btn-sm btn-hover-primary', 'liclass'=>'page-item'));
            ?>
        </div>
    </div>                           
</div>