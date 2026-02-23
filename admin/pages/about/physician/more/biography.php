<?php 
$biography = $db->get('contents', array('type'=>'about-doctor-biography'));
if($biography==false){
    $site->redirect($site->adminurl.'404/');
}

if(isset($_POST['submit'])){
    //$title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $site->msg('Error ocuured.');

    $data = array('description'=>$desc);

    // if(isset($_FILES['image'])){
    //     $file = $_FILES['image'];
    //     if($file['name']!=''){
    //         $newimg = $site->upload_img($file, 'about', 'random', 578, 722, true);
    //         $data['image'] = $newimg;
    //         $newimg?$site->remove_file('uploads/about/'.$biography->image):'';
    //     }
    // }

    if(isset($_FILES['cv'])){
        $cv = $_FILES['cv'];
        if($cv['name']!='' && $cv['size']<2000000){
            $file = $site->upload_file($cv, 'about', '', array('pdf'), '0');
            if($file!='' ){
                $data['link'] = $file;
                $file?$site->remove_file('uploads/about/'.$biography->link):'';
            }
        }
    }

    $db->update('contents', array('type'=>'about-doctor-biography'), $data);
    $site->msg('Biography successfully updated.', 'success');
    $site->redirect($site->adminurl.'about/physician/more-about-doctor/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="bg-light p-10 rounded-3">
        <div class="row mb-3">
            <div class="col-md-12">
                <!--<div class="mb-4">
                    <label class="required form-label">Title</label>
                    <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php //echo $biography!=false?$biography->title:''?>">
                </div>
                <div class="mb-4">
                    <label class="required form-label">Image</label>
                    <input type="file" name="image" class="form-control" <?php //echo $biography!=false && $biography->image!=''?'':'data-type="string"'?> accept="image/*">
                    <small>*Image Size 578px X 722px</small>
                </div>-->
                <div class="mb-4">
                    <label class="form-label">CV</label>
                    <input type="file" name="cv" class="form-control mb-2" accept="application/pdf" >
                    <small>*File size must be less than 2 MB</small>
                    <?php
                    if($biography!=false && $biography->link!=''){
                        ?>
                        <a href="../uploads/about/<?php echo $biography->link?>" target="_blank" class="badge bg-primary ms-4">View</a>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <!--<div class="col-md-4">
                <?php 
                //if($biography!=false && $biography->image!=''){
                    ?>
                    <div class="mt-5 ms-3">
                        <img src="../uploads/about/<?php //echo $biography->image?>" width="150">
                        <br/> <br/>
                    </div>
                    <?php
                //}
                ?>
            </div>-->
        </div>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="mb-4">
                    <label class="form-label">Description</label>
                    <textarea class="editorsmall" name="description"><?php echo $biography!=false?$biography->description:''?></textarea>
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