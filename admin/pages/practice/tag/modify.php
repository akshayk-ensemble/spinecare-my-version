<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$tag = $db->get('forum_tags', array('id'=>$id));
if($id!='new' && $tag==false){
    $site->redirect($site->adminurl.'practice/tag/');
}
$is_new = $id =='new';

if(isset($_POST['title'], $_POST['order'])){
    $title  = $site->esc($_POST['title']);
    $order  = $site->esc($_POST['order']);
    $order  = $order!=''?$order:NULL;
    $site->msg('Error ocuured.');
    
    if($title!=''){
        $data = array('title'=>$title, 'srt'=>$order);

        if($is_new){
            $id = $db->insert('forum_tags', $data);
            $site->msg('Tag successfully added.', 'success');
        }else{
            $db->update('forum_tags', array('id'=>$id), $data);
            $site->msg('Tag successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'practice/tag/modify/'.$id.'/');
}
?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Tag</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="practice/tag/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Tag</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="practice/tag/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-10">
                    <div class="mb-4">
                        <label class="form-label required">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title" class="form-control" value="<?php echo $tag!=false?$tag->title:''?>">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="mb-4">
                        <label class="form-label">Order</label>
                        <input type="text" name="order" class="form-control" value="<?php echo $tag!=false?$tag->srt:''?>">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>