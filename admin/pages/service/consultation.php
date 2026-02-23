<?php 
$consultation = $db->get('contents', array('type'=>'about-service-consultation'));
if($consultation==false){
    $site->redirect($site->adminurl);
}

if(isset($_POST['title'], $_POST['submit'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $label  = $site->esc($_POST['label']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'description'=>$desc, 'label'=>$label);

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'services', 'random', 972, 648, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/services/'.$consultation->image):'';
            }
        }

        //video upload
        if(isset($_FILES['video'])){
            $file = $_FILES['video'];
            if($file['name']!='' && $file['size']<5000000){
                $video = $site->upload_file($file, 'services', '');
                $data['link'] = $video;
                $video?$site->remove_file('uploads/services/'.$consultation->link):'';
            }
        }

        $db->update('contents',array('type'=>'about-service-consultation'), $data);
        $site->msg('Consultations successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'service/consultation/');
}

//Remove Video
if(isset($_GET['remove'])){
    $site->msg();
    $id = $site->esc($_GET['remove']);
    if(intval($id)>0){
        $video = $db->get('contents', array('type'=>'about-service-consultation'), 'link');
        $video?$site->remove_file('uploads/services/'.$video->link):'';
        $db->update('contents', array('type'=>'about-service-consultation'), array('link'=>NULL));  
        $site->msg('Video removed successfully.', 'success');
    }
    $site->redirect($site->adminurl.'service/consultation/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Consultations</div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $consultation!=false?$consultation->title:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="required form-label">Image</label>
                        <input type="file" name="image" class="form-control" <?php echo $consultation!=false && $consultation->image!=''?'':'data-type="string"'?> accept="image/*">
                        <small>*Image Size 972px X 648px</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Video Label</label>
                        <input type="text" name="label" class="form-control" value="<?php echo $consultation!=false?$consultation->label:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Video Upload</label>
                        <input type="file" name="video" class="form-control" accept="video/*">
                        <small>*Video size must be less than 5 MB</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php 
                    if($consultation!=false && $consultation->image!=''){
                        ?>
                        <div class="mt-5 ms-3">
                            <img src="../uploads/services/<?php echo $consultation->image?>" width="200">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    if($consultation!=false && $consultation->link!=''){
                        ?>
                        <div>
                            <video width="250" height="180" controls autoplay>
                                <source src="../uploads/services/<?php echo $consultation->link?>">
                            </video>
                            <a href="service/consultation/?remove=1" class="badge badge-danger" onclick="return confirm('Are you sure ?');">Remove Video</a>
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
                        <textarea class="editorsmall" name="description"><?php echo $consultation!=false?$consultation->description:''?></textarea>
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