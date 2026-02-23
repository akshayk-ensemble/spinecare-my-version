<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$banner = $db->get('home_subbanner', array('id'=>$id));
if($id!='new' && $banner==false){
    $site->redirect($site->adminurl.'home/sub-banner/');
}
$is_new = $id =='new';

if(isset($_POST['title'], $_POST['order'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $order  = intval($_POST['order']);
    $btnlbl = $site->esc($_POST['btnlbl']);
    $btnlnk = $site->esc($_POST['btnlnk']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'description'=>$desc, 'srt'=>$order, 'btn_link'=>$btnlnk, 'btn_label'=>$btnlbl);

        if(isset($_FILES['bimage'])){
            $bfile = $_FILES['bimage'];
            if($bfile['name']!=''){
                $bnewimg = $site->upload_img($bfile, 'home', 'random', 1642, 590, true);
                $data['bimage'] = $bnewimg;
                $bnewimg?$site->remove_file('uploads/home/'.$banner->bimage):'';
            }
        }
        if(isset($_FILES['fimage'])){
            $ffile = $_FILES['fimage'];
            if($ffile['name']!=''){
                $fnewimg = $site->upload_img($ffile, 'home', 'random', 576, 540, true);
                $data['fimage'] = $fnewimg;
                $fnewimg?$site->remove_file('uploads/home/'.$banner->fimage):'';
            }
        }
        if($is_new){
            $id = $db->insert('home_subbanner', $data);
            $site->msg('Sub Banner successfully added.', 'success');
        }else{
            $db->update('home_subbanner',array('id'=>$id), $data);
            $site->msg('Sub Banner successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'home/sub-banner/modify/'.$id.'/');
}

?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Sub Banner</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="home/sub-banner/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Banner</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="home/sub-banner/">  <i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <textarea  name="title" data-type="string" data-label="Title"  class="form-control" rows="3"><?php echo $banner!=false?$banner->title:''?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="required form-label">Background Image</label>
                                <input type="file" name="bimage" class="form-control" <?php echo $banner!=false && $banner->bimage!=''?'':'data-type="string"'?> accept="image/*">
                                <small>*Image Size 1642px X 590px</small>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="mb-4">
                                <label class="form-label">Foreground Image</label>
                                <input type="file" name="fimage" class="form-control" accept="image/*">
                                <small>*Image Size 576px X 540px</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-4">
                                <label class="form-label">Order</label>
                                <input type="number" name="order" class="form-control" value="<?php echo $banner!=false?$banner->srt:''?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php 
                    if($banner!=false && $banner->bimage!=''){
                        ?>
                        <div class="mt-8 ms-5">
                            <img src="../uploads/home/<?php echo $banner->bimage?>" width="280">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    if($banner!=false && $banner->fimage!=''){
                        ?>
                        <div class="mt-4 ms-5">
                            <img src="../uploads/home/<?php echo $banner->fimage?>" width="150">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Button Label</label>
                                <input type="text" class="form-control" name="btnlbl" value="<?php echo $banner!=false?$banner->btn_label:''?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Button Link</label>
                                <input type="text" class="form-control" name="btnlnk" value="<?php echo $banner!=false?$banner->btn_link:''?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="5"><?php echo $banner!=false?$banner->description:''?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>