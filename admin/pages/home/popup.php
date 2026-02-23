<?php 
$popup = $db->get('contents', array('type'=>'home-popup'));
if(isset($_POST['title'], $_POST['description'], $_POST['status'], $_POST['label'])){
    $title = $site->esc($_POST['title']);
    $desc = $site->esc($_POST['description']);
    $label = $site->esc($_POST['label']);
    $link = $site->esc($_POST['link']);
    $status = intval($_POST['status']);

    if($status!=''){
        $data = array('title'=>$title, 'description'=>$desc, 'label'=>$label, 'link'=>$link, 'subtitle'=>$status); 
        //image upload
        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'home', 'random', 1200);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/home/'.$popup->image):'';
            }
        }
        $db->update('contents',array('type'=>'home-popup'), $data);
        $site->msg('Popup successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'home/popup/');
}
if(isset($_GET['delimg'])){
    $db->update('contents',array('type'=>'home-popup'), array('image'=>NULL));
    $site->remove_file('uploads/home/'.$popup->image);
    $site->msg('Image successfully deleted.', 'success');
    $site->redirect($site->adminurl.'home/popup/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Home Banner Popup</div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $popup!=false?$popup->title:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php 
                    if($popup!=false && $popup->image!=''){
                        ?>
                        <div class="mt-8 ms-5">
                            <img src="../uploads/home/<?php echo $popup->image?>" width="280">
                            <br/> <br/> 
                            <a class="btn btn-sm btn-info " href="home/popup/?delimg=1">Delete</a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-lg-6">
                    <div class="mb-4">
                        <label class="form-label">Button Label</label>
                        <input type="text" name="label" class="form-control" value="<?php echo $popup!=false?$popup->label:''?>">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-4">
                        <label class=" form-label">Button Link</label>
                        <input type="text" name="link" class="form-control" value="<?php echo $popup!=false?$popup->link:''?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="5"><?php echo $popup!=false?$popup->description:''?></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label mb-5 required">Status</label>
                        <div id="categrySec">
                            <div class="form-check form-check-inline mb-4">
                                <label class="form-check-label">Enable                                  
                                    <input class="form-check-input" <?php echo $popup!=false && $popup->subtitle!=0?'checked':''?>  type="radio" name="status" value="1">
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-4">
                                <label class="form-check-label"> Disable       
                                    <input class="form-check-input" <?php echo $popup!=false && $popup->subtitle==0?'checked':''?>  type="radio" name="status" value="0">
                                </label>
                            </div>         
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form> 

 