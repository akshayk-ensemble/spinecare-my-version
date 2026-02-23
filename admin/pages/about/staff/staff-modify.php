<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$staff = $db->get('about_staffs', array('id'=>$id));
if($id!='new' && $staff==false){
    $site->redirect($site->adminurl.'about/staff/staff-list/');
}
$is_new = $id =='new';

if(isset($_POST['name'])){
    $name  = $site->esc($_POST['name']);
    $spec  = $site->esc($_POST['speciality']);
    $order = intval($_POST['order']);
    $order = $order!=0?$order:NULL;
    $link  = $site->esc($_POST['link']);
    $site->msg('Error ocuured.');

    if($name!=''){
        $data = array('name'=>$name, 'srt'=>$order, 'link'=>$link, 'description'=>$spec);

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'our-staffs', 'random', 342, 428, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/our-staffs/'.$staff->image):'';
            }
        }

        if($is_new){
            $id = $db->insert('about_staffs', $data);
            $site->msg('Staff successfully added.', 'success');
        }else{
            $db->update('about_staffs', array('id'=>$id), $data);
            $site->msg('Staff successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'about/staff/staff-modify/'.$id.'/');
}
?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Collaborating Provider</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="about/staff/staff-modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Collaborating Provider</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="about/staff/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" data-type="string" data-label="Name"  class="form-control" value="<?php echo $staff!=false?$staff->name:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Website Link</label>
                        <input type="text" name="link" class="form-control" value="<?php echo $staff!=false?$staff->link:''?>">
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <div class="mb-4">
                                <label class="required form-label">Image</label>
                                <input type="file" name="image" class="form-control" <?php echo $staff!=false && $staff->image!=''?'':'data-type="string"'?> accept="image/*">
                                <small>*Image Size 342px X 428px</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-4">
                                <label class="form-label">Order</label>
                                <input type="text" name="order" class="form-control" value="<?php echo $staff!=false?$staff->srt:''?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php 
                    if($staff!=false && $staff->image!=''){
                        ?>
                        <div class="mt-5 ms-3">
                            <img src="../uploads/our-staffs/<?php echo $staff->image?>" width="200">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Speciality</label>
                        <textarea name="speciality" class="form-control"><?php echo $staff!=false?$staff->description:''?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>

<?php 
$account->addfooterjs('about', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?> 