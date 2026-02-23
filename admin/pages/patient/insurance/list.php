<?php 
$kw = isset($_GET['kw'])?$site->esc($_GET['kw']):'';

if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('contents', array('id'=>$id));  
        $site->msg('Insurance successfully deleted.', 'success');
    }
    $site->redirect();
}
$getInsurance = $db->get('contents', array('type'=>'insurance', '#all'=>1, '#srt'=>'srt asc'), 'id, title, image, srt'); 
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">
            <h4>Insurance List</h4>
        </div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="patient/insurance/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Insurance</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <?php
            if(!empty($getInsurance->data)){
                ?>
                <!--begin::Table-->
                <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getInsurance->data as $ins){
                            $img = $ins->image==''?'../assests/images/no-image.jpg':'../uploads/insurance/'.$ins->image;
                            ?>
                            <tr>
                                <td><?php echo $ins->srt?></td>
                                <td><img src="<?php echo $img?>" height="50"></td>
                                <td><?php echo $ins->title?></td>
                                <td class="text-end">
                                    <a href="patient/insurance/modify/<?php echo $ins->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Insurance">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="patient/insurance/?delete=<?php echo $ins->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Insurance">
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
                    <!--end::Table body-->
                </table>
                <!--end::Table-->
                <?php
            }else{
                ?>
                <div class="text-center"><strong>No insurance added..</strong></div>
                <?php
            }
            ?>
        </div>
        <!--end::Table container-->
    </div>
</div>

<?php
$account->addfooterjs('patient', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>