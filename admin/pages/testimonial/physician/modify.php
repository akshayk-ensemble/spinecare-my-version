<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$client = $db->get('testimonial', array('id'=>$id));
if($id!='new' && $client==false){
    $site->redirect($site->adminurl.'testimonial/physician/');
}
$is_new = $id =='new';

if(isset($_POST['name'])){
    $name           = $site->esc($_POST['name']);
    $designation    = $site->esc($_POST['designation']);
    $desc           = $site->esc($_POST['description']);

    if($name!=''){
        $data = array('name'=>$name, 'description'=>$desc, 'type'=>'physician', 'designation'=>$designation);

        // if(isset($_FILES['image'])){
        //     $file = $_FILES['image'];
        //     if($file['name']!=''){
        //         $newimg = $site->upload_img($file, 'testimonial', 'random', '80', '80', true);
        //         $data['image'] = $newimg;
        //         !$is_new?$site->remove_file('uploads/testimonial/'.$client->image):'';
        //     }
        // }
        if($is_new){
            $id = $db->insert('testimonial', $data);
            $site->msg('Physician Testimonial successfully added.', 'success');
        }else{
            $db->update('testimonial',array('id'=>$id), $data);
            $site->msg('Physician Testimonial successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'testimonial/physician/modify/'.$id.'/');
}

?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label"><?php echo $is_new?'Add ':'Edit '?>Physician Testimonial</h3>
                    </div>
                    <div class="card-toolbar">
                        <?php 
                        echo '<a href="testimonial/physician/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                        if(!$is_new){
                            echo '<a href="testimonial/physician/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"> </i> Add New Testimonial</a>';
                        }
                        ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label class="form-label required">Name</label>
                                        <input  placeholder="Name" name="name"  class="form-control" type="text" data-type="string" data-label="Name" value="<?php echo $client!=false?$client->name:''?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label class="form-label">Designation</label>
                                        <input  placeholder="Designation" name="designation"  class="form-control" type="text" value="<?php echo $client!=false?$client->designation:''?>">
                                    </div>
                                </div>
                                <!--<div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Image</label>
                                        <input type="file" name="image" class="form-control">
                                        <small>*Image Size 80px X 80px</small>
                                    </div>
                                </div>-->
                            </div>
                        </div>
                        <!--<div class="col-lg-4 mt-5 pt-5">
                            <?php 
                            //if($client!=false && $client->image!=''){
                                ?>
                                <div class="form-group">
                                    <img src="../uploads/testimonial/<?php //echo $client->image?>" width="100">
                                    <br/> <br/>
                                </div>
                                <?php
                            //}
                            ?>
                        </div>-->
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label class="form-label">Review</label>
                                <textarea class="editorsmall" name="description"><?php echo $client!=false?$client->description:''?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form> 
<?php 
$account->addfooterjs('testimonial', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?>