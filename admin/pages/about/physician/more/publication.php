<?php 
$publication = $db->get('contents', array('type'=>'about-doctor-publication'));
if($publication==false){
    $site->redirect($site->adminurl.'404/');
}

if(isset($_POST['title'], $_POST['submit'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'description'=>$desc);
        $db->update('contents',array('type'=>'about-doctor-publication'), $data);
        $site->msg('Publication successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'about/physician/more-about-doctor/publication/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="bg-light p-10 rounded-3">
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="mb-4">
                    <label class="required form-label">Title</label>
                    <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $publication!=false?$publication->title:''?>">
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="mb-4">
                    <label class="form-label">Description</label>
                    <textarea class="editorsmall" name="description"><?php echo $publication!=false?$publication->description:''?></textarea>
                </div>
            </div>
        </div>
        <div class="text-center ">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>

<?php 
$account->addfooterjs('about', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?> 