<?php
if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $form = $db->get('patient_forms', array('id'=>$id), 'file');
        $form?$site->remove_file('uploads/patient-form/'.$form->file):'';
        $db->delete('patient_forms', array('id'=>$id));    
        $site->msg('Form Removed Successfully.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Form List</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="patient/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Form</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 simple_datatable">
                <?php   
                $getForms = $db->get('patient_forms', array('#all'=>1, '#srt'=>'id desc'), 'id, title');
                if(!empty($getForms->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Title</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getForms->data as $frm){
                            ?>
                            <tr>
                                <td><?php echo $frm->title?></td>
                                <td class="text-end">
                                    <a href="patient/modify/<?php echo $frm->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Form">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="patient/?delete=<?php echo $frm->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Form">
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
                        <td colspan="5"><div class="text-center"><strong>No form added..</strong></div></td>
                    </tr>
                    <?php
                }
                ?>
            </table>
            <!--end::Table-->
        </div>
        <!--end::Table container-->
    </div>     
</div>

<?php
$account->addfooterjs('patient', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>