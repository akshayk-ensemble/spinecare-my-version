<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$form = $db->get('practice_forms', array('id'=>$id));
if($id!='new' && $form==false){
    $site->redirect($site->adminurl.'practice/form/');
}
$is_new = $id =='new';

if(isset($_POST['title'], $_POST['catid'], $_POST['order'])){
    $title  = $site->esc($_POST['title']);
    $catid  = intval($_POST['catid']);
    $order  = $site->esc($_POST['order']);
    $order  = $order!=''?$order:NULL;
    $site->msg('Error ocuured.');
    
    if($title!=''){
        $data = array('title'=>$title, 'catid'=>$catid, 'srt'=>$order);
        $formTitle  = $title.'-'.$site->randomstr(2, 'n');

        if(isset($_FILES['patform'])){
            $file = $_FILES['patform'];
            if($file['name']!='' && $file['size']<5000000){
                $newfile = $site->upload_file($file, 'practice-form', $formTitle, array('pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt','xls','xlsx'), '0');
                if($newfile!='' ){
                    $data['file'] = $newfile;
                    $newfile?$site->remove_file('uploads/practice-form/'.$form->file):'';
                }
            }else{
                $site->msg('Please upload a file that is no more than 5 MB.', 'error');
            }
        }

        if($is_new){
            $id = $db->insert('practice_forms', $data);
            $site->msg('Form successfully added.', 'success');
        }else{
            $db->update('practice_forms', array('id'=>$id), $data);
            $site->msg('Form successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'practice/form/modify/'.$id.'/');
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
                    <a class="btn btn-sm btn-primary me-3" href="practice/form/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Form</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="practice/form/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-10">
                    <div class="mb-4">
                        <label class="form-label required">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title" class="form-control" value="<?php echo $form!=false?$form->title:''?>">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="mb-4">
                        <label class="form-label">Order</label>
                        <input type="text" name="order" class="form-control" value="<?php echo $form!=false?$form->srt:''?>">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-4">
                        <label class="form-label required">Category</label>
                        <select name="catid" data-control="select2" data-hide-search="false" class="form-select" data-placeholder="Choose Category" data-type="string" data-label="Category">
                            <option value=""></option>
                            <?php
                            function renderCategoryOptions($categories, $parentId = null, $level = 0, $selectedCategoryId = false) {
                                foreach($categories as $cat){
                                    if($cat->parentid == $parentId){ // Match categories with the current parent
                                        ?>
                                        <option value="<?php echo $cat->id?>" <?php echo $selectedCategoryId == $cat->id?'selected':''?>>
                                            <?php echo str_repeat('&nbsp;&nbsp;--&nbsp;&nbsp;', $level).' '.$cat->title?>
                                        </option>
                                        <?php
                                        // Recursively render subcategories
                                        renderCategoryOptions($categories, $cat->id, $level+1, $selectedCategoryId);
                                    }
                                }
                            }

                            // Fetch all categories
                            $categories = $db->get('practice_form_categories', array('#all'=>1, '#srt'=>'srt asc'), 'title, id, parentid');
                            if(!empty($categories->data)) {
                                renderCategoryOptions($categories->data, null, 0, $form!=false? $form->catid:false);
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-4">
                        <div>
                            <label class="form-label required">Upload File</label>
                            <input type="file" name="patform" id="patient-form" <?php echo $form!=false&&$form->file==''?'data-type="string"':''?> onchange="uploadSize(this, 'patient-form')" data-label="Form" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.xls,.xlsx">
                            <small>*File size must be less than 5 MB</small>
                            <?php
                            if($form!=false && $form->file!=''){
                                ?>
                                <a href="../uploads/practice-form/<?php echo $form->file?>" target="_blank" class="badge bg-primary ms-4 mt-2">View File</a>
                                <?php
                            }
                            ?>
                        </div>
                        <div id="fileError" class="text-danger mt-2 mb-2" style="display:none;">Please upload a file that is no more than 5 MB.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>

<?php 
$account->addfooterjs('practice', array($assetUrl.'pagejs/upload-size.js'));
?>	