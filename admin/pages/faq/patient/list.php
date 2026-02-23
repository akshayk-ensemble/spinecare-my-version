<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('faq', array('id'=>$id));  
        $site->msg('FAQ successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="bg-light pt-5 ps-10 pe-10 pb-10 rounded-3">
    <div class="row">
        <div class="col-md-8">
            <h4>FAQ List</h4>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-sm btn-primary" href="faq/patient/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New FAQ</a>
        </div>
    </div>
    <!--begin::Table container-->
    <div class="table-responsive">
        <!--begin::Table-->
        <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
            <?php   
            $getFaq = $db->get('faq', array('type'=>'patient-education', '#all'=>1, '#srt'=>'srt asc'), 'id, title, srt');          
            if(!empty($getFaq->data)){
                ?>
                <!--begin::Table head-->
                <thead>
                    <tr class="fw-bold text-dark fs-6 fw-bolder">
                        <th>#</th>
                        <th>Question</th>
                        <th class="text-end w-25">Actions</th>
                    </tr>
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody>
                    <?php
                    foreach($getFaq->data as $faq){
                        ?>
                        <tr>
                            <td><?php echo $faq->srt?></td>
                            <td><?php echo $faq->title?></td>
                            <td class="text-end">
                                <a href="faq/patient/modify/<?php echo $faq->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit FAQ">
                                    <i class="ki-duotone ki-pencil fs-3 text-primary">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </a>
                                <a href="faq/patient/?delete=<?php echo $faq->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove FAQ">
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
                <?php
            }else{
                ?>
                <tr>
                    <td colspan="5"><div><strong>No faq added..</strong></div></td>
                </tr>
                <?php
            }
            ?>
        </table>
        <!--end::Table-->
    </div>
    <!--end::Table container-->
</div>

<?php
$account->addfooterjs('faq', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>