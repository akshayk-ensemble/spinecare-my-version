<?php 
$id = isset($_GET['v4'])?$_GET['v4']:'new';
$category = $db->get('service_condition_category', array('id'=>$id));
if($id!='new' && $category==false){
    $site->redirect($site->adminurl.'service/condition/category/');
}
$is_new = $id =='new';

if(isset($_POST['title'])){
    $title  = $site->esc($_POST['title']);
    $order = intval($_POST['order']);
    $order = $order!=0?$order:NULL;
    $site->msg('Error ocuured.');
    
    if($title!=''){
        $data = array('title'=>$title, 'srt'=>$order);

        if($is_new){
            $id = $db->insert('service_condition_category', $data);
            $site->msg('Form successfully added.', 'success');
        }else{
            $db->update('service_condition_category', array('id'=>$id), $data);
            $site->msg('Form successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'service/condition/category/modify/'.$id.'/');
}
?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Category</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="service/condition/category/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Category</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="service/condition/category/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-10">
                    <div class="mb-4">
                        <label class="form-label required">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title" class="form-control" value="<?php echo $category!=false?$category->title:''?>">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="mb-4">
                        <label class="form-label">Order</label>
                        <input type="text" name="order" class="form-control" value="<?php echo $category!=false?$category->srt:''?>">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>