<?php 
$id = isset($_GET['v2'])?$_GET['v2']:'new';
$form = $db->get('patient_forms', array('id'=>$id));
if($id!='new' && $form==false){
    $site->redirect($site->adminurl.'patient/');
}
$is_new = $id =='new';

if(isset($_POST['title'])){
    $title  = $site->esc($_POST['title']);
    $site->msg('Error ocuured.');
    
    if($title!=''){
        $data = array('title'=>$title);

        if(isset($_FILES['patform'])){
            $file = $_FILES['patform'];
            if($file['name']!='' && $file['size']<5000000){
                $newfile = $site->upload_file($file, 'patient-form', '', array('pdf'), '0');
                if($newfile!='' ){
                    $data['file'] = $newfile;
                    $newfile?$site->remove_file('uploads/patient-form/'.$form->file):'';
                }
            }
        }

        if($is_new){
            $id = $db->insert('patient_forms', $data);
            $site->msg('Form successfully added.', 'success');
        }else{
            $db->update('patient_forms', array('id'=>$id), $data);
            $site->msg('Form successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'patient/modify/'.$id.'/');
}
?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Form</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="patient/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Form</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="patient/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-6">
                    <div class="mb-4">
                        <label class="form-label required">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title" class="form-control" value="<?php echo $form!=false?$form->title:''?>">
                    </div>
                </div>
                <!--<div class="col-lg-2">
                    <div class="mb-4">
                        <label class="form-label required">Order</label>
                        <input type="text" name="order" data-type="string" data-label="Order" class="form-control" value="<?php //echo $form!=false?$form->srt:''?>">
                    </div>
                </div>-->
                <div class="col-lg-6">
                    <div class="mb-4">
                        <label class="form-label required">Upload File</label>
                        <input type="file" name="patform" <?php echo $form!=false&&$form->file==''?'data-type="string"':''?> data-label="Form" class="form-control" accept="application/pdf">
                        <small>*File size must be less than 5 MB</small>
                        <?php
                        if($form!=false && $form->file!=''){
                            ?>
                            <a href="../uploads/patient-form/<?php echo $form->file?>" target="_blank" class="badge bg-primary ms-4 mt-2">View</a>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>