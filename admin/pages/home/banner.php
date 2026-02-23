<?php 
$banner = $db->get('contents', array('type'=>'home-mainbanner'));
if($banner==false){
    $site->redirect($site->adminurl.'home/banner/');
}

if(isset($_POST['title'], $_POST['submit'])){
    $title      = $site->esc($_POST['title']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title);

        //video upload
        if(isset($_FILES['video'])){
            $file = $_FILES['video'];
            if($file['name']!='' && $file['size']<5000000){
                $video = $site->upload_file($file, 'home', '');
                $data['image'] = $video;
                $video?$site->remove_file('uploads/home/'.$banner->image):'';
            }
        }

        $db->update('contents',array('type'=>'home-mainbanner'), $data);
        $site->msg('Main Banner successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'home/banner/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Change Banner</div>
            <!--<div class="card-toolbar">
                <a class="btn btn-sm btn-success" href="home/banner/">  <i class="fas fa-backward"></i> Back</a>
            </div>-->
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <textarea  name="title" data-type="string" data-label="Title"  class="form-control" rows="3"><?php echo $banner!=false?$banner->title:''?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label required">Video Upload</label>
                        <input type="file" name="video" class="form-control" accept="video/*" <?php echo $banner!=false&&$banner->image==''?'data-type="string"':''?>>
                        <small>*Video size must be less than 5 MB</small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php 
                    if($banner!=false && $banner->image!=''){
                        ?>
                        <div>
                            <video width="320" height="240" controls autoplay>
                                <source src="../uploads/home/<?php echo $banner->image?>">
                            </video>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>  