<?php 
$recovery = $db->get('contents', array('type'=>'about-service-recovery'));
if($recovery==false){
    $site->redirect($site->adminurl);
}

if(isset($_POST['title'], $_POST['submit'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $label  = $site->esc($_POST['label']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'description'=>$desc);

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'services', 'random', 1178, 785, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/services/'.$recovery->image):'';
            }
        }

        $db->update('contents',array('type'=>'about-service-recovery'), $data);
        $site->msg('Rehabilitation and Recovery successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'service/recovery/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Pain Procedures</div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $recovery!=false?$recovery->title:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="required form-label">Image</label>
                        <input type="file" name="image" class="form-control" <?php echo $recovery!=false && $recovery->image!=''?'':'data-type="string"'?> accept="image/*">
                        <small>*Image Size 1178px X 785px</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php 
                    if($recovery!=false && $recovery->image!=''){
                        ?>
                        <div class="mt-5 ms-3">
                            <img src="../uploads/services/<?php echo $recovery->image?>" width="200">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="editorsmall" name="description"><?php echo $recovery!=false?$recovery->description:''?></textarea>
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