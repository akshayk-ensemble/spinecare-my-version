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
        $db->delete('landing_page_enquiries', array('id'=>$id));    
        $site->msg('Enquiry Removed Successfully.', 'success');
    }
    $site->redirect();
}

$urlStr = '';
$limit = 20;
$data = array('#all'=>1, '#srt'=>'created_at desc', '#cus'=>'1', '#limit'=>$limit, '#page'=>$page);
if($kw!=''){
    $data['#cus'].= " and (`name` like '%$kw%' or `phone` like '%$kw%' or `email` like '%$kw%') ";
    $urlStr.='&kw='.$kw;
}  
if($dt!=''){
    if($strtdte!='' && $enddte!=''){
        $data['#cus'].= ' and `created_at` >= "'.date('Y-m-d 00:00:00', strtotime($strtdte)).'" and  `created_at` <= "'.date('Y-m-d 23:59:59', strtotime($enddte)).'"';
    }
    $urlStr= '&dt='.$dt;
}
$getEnquiry = $db->get('landing_page_enquiries', $data, ' id, name, phone, email, message, created_at'); 
?>
<div class="card mb-5 mb-xl-8">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Enquiries <?php echo !empty($getEnquiry->data)&&$getEnquiry->total>0?'('.$getEnquiry->total.')':''?></span>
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
                            <input type="text" class="form-control" id="kt_daterangepicker" name="dt" value="<?php echo $dt!=''?$dt:''?>" placeholder="Enquiry Date" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="d-inline-block mb-3">
                        <button class="btn btn-sm btn-primary me-2">Find</button>
                        <a href="lp-enquiry/" class="text-primary">Clear All</a>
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
                if(!empty($getEnquiry->data)){
                    ?>
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Enquiry Date</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($getEnquiry->data as $enq){
                            ?>
                            <tr>
                                <td>
                                    <?php echo date('d-m-Y', strtotime($enq->created_at))?><br>
                                    <span class="text-muted"><?php echo date('h:i A', strtotime($enq->created_at))?></span>
                                </td>
                                <td><?php echo $enq->name?></td>
                                <td><?php echo $enq->phone?></td>
                                <td><?php echo $enq->email?></td>
                                <td><?php echo $enq->message?></td>
                                <td class="text-end">
                                    <!--<a href="javascript::" onclick="copyLink('<?php //echo $site->domain.'unsubscribe/?email='.$sub->email?>')" class="btn btn-icon btn-bg-light btn-active-color-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy Unsubscribe Link">
                                        <i class="ki-duotone ki-copy fs-3 text-info"></i>
                                    </a>-->
                                    <a href="lp-enquiry/?delete=<?php echo $enq->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Enquiry">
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
                        <td colspan="5"><div><strong>No enquiry added..</strong></div></td>
                    </tr>
                    <?php
                }
                ?>
            </table>
            <!--end: Datatable-->
        </div> 
        <div class="text-center">
            <?php 
            $site->pagination(array('total'=>$getEnquiry->pages, 'current'=>$page, 'link'=>'lp-enquiry/?pgn=%s'.$urlStr, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'btn btn-sm btn-hover-primary', 'liclass'=>'page-item'));
            ?>
        </div>
    </div>                           
</div>

<?php 
$account->addfooterjs('lp-enquiry', array($assetUrl.'pagejs/subscription.js'));
?>	