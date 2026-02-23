<?php 
$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$kw = isset($_GET['kw'])?$site->esc($_GET['kw']):'';

if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('selfpay_items', array('id'=>$id));  
        $site->msg('Self pay successfully deleted.', 'success');
    }
    $site->redirect();
}

$getData = $db->get('selfpay_items', array('#all'=>1));
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">
            <h4>Self Pay Options</h4>
        </div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="patient/self-pay/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add Self Pay Options</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <?php
            if(!empty($getData->data)){
                ?>
                <!--begin::Table-->
                <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Items</th>
                            <th>Amount</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getData->data as $it){
                            ?>
                            <tr>
                                <td><?php echo $it->title?></td>
                                <td>$<?php echo $it->amount?></td>
                                <td class="text-end">
                                    <a href="patient/self-pay/?delete=<?php echo $it->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Insurance">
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
                <div class="text-center"><strong>No self pay options added..</strong></div>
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
