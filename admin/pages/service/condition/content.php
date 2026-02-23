<?php 
$condition = $db->get('contents', array('type'=>'about-service-condition'));
if($condition==false){
    $site->redirect($site->adminurl);
}

if(isset($_POST['title'], $_POST['submit'])){
    $title      = $site->esc($_POST['title']);
    $desc       = $site->esc($_POST['description']);

    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'subtitle'=>$desc);
        $db->update('contents',array('type'=>'about-service-condition'), $data);
        $site->msg('Conditions we treat successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'service/condition/content/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Conditions we treat Content</div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $condition!=false?$condition->title:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?php echo $condition!=false?$condition->subtitle:''?></textarea>
                    </div>
                </div>
            </div>
            <div class="text-center ">
                <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
            </div>
        </div>
    </div>
</form>

<?php 
$account->addfooterjs('service', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?> 