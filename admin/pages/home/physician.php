<?php 
$physician = $db->get('contents', array('type'=>'home-physician'));
if($physician==false){
    $site->redirect($site->adminurl.'home/physician/');
}

if(isset($_POST['title'], $_POST['submit'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'description'=>$desc);

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'home', 'random', 2880, 1380, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/home/'.$physician->image):'';
            }
        }
        $db->update('contents',array('type'=>'home-physician'), $data);
        $site->msg('Physician/Medical Personnal section successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'home/physician/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Edit Physician/Medical Personnal</div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $physician!=false?$physician->title:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="required form-label">Image</label>
                        <input type="file" name="image" class="form-control" <?php echo $physician!=false && $physician->image!=''?'':'data-type="string"'?> accept="image/*">
                        <small>*Image Size 2880px X 1380px</small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php 
                    if($physician!=false && $physician->image!=''){
                        ?>
                        <div class="mt-8 ms-5">
                            <img src="../uploads/home/<?php echo $physician->image?>" width="280">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="5"><?php echo $physician!=false?$physician->description:''?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form> 