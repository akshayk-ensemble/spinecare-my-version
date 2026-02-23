<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$partner = $db->get('about_our_partners', array('id'=>$id));
if($id!='new' && $partner==false){
    $site->redirect($site->adminurl.'about/staff/staff-list/');
}
$is_new = $id =='new';

if(isset($_POST['title'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $order  = intval($_POST['order']);
    $order  = $order!=''?$order:NULL;
    $link   = $site->esc($_POST['link']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'description'=>$desc, 'srt'=>$order, 'link'=>$link);

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'our-partners', 'random', 400, 200, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/our-partners/'.$partner->image):'';
            }
        }

        if($is_new){
            $id = $db->insert('about_our_partners', $data);
            $site->msg('Partner successfully added.', 'success');
        }else{
            $db->update('about_our_partners', array('id'=>$id), $data);
            $site->msg('Partner successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'about/partner/modify/'.$id.'/');
}
?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Partner</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="about/partner/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Partner</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="about/partner/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label required">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title" class="form-control" value="<?php echo $partner!=false?$partner->title:''?>">
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <div class="mb-4">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" >
                                <small>*Image Size 400px X 200px</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-4">
                                <label class="form-label">Order</label>
                                <input type="text" name="order" class="form-control" value="<?php echo $partner!=false?$partner->srt:''?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Link</label>
                        <input type="text" name="link" class="form-control" value="<?php echo $partner!=false?$partner->link:''?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <?php 
                    if($partner!=false && $partner->image!=''){
                        ?>
                        <div class="mt-5 ms-3">
                            <img src="../uploads/our-partners/<?php echo $partner->image?>" width="200">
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
                        <textarea name="description" rows="4" class="editorsmall"><?php echo $partner!=false?$partner->description:''?></textarea>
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