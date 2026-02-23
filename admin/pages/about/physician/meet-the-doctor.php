<?php 
$meetdoctor = $db->get('contents', array('type'=>'about-meet-doctor'));
if($meetdoctor==false){
    $site->redirect($site->adminurl.'404/');
}

if(isset($_POST['name'], $_POST['designation'], $_POST['specialization'], $_POST['description'])){
    $name  = $site->esc($_POST['name']);
    $desig = $site->esc($_POST['designation']);
    $speci = $site->esc($_POST['specialization']);
    $desc  = $site->esc($_POST['description']);
    $site->msg('Error ocuured.');

    if($name!=''){
        $data = array('title'=>$name, 'description'=>$desc, 'subtitle'=>$desig, 'label'=>$speci);

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'about', 'random', 578, 722, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/about/'.$meetdoctor->image):'';
            }
        }

        $db->update('contents', array('type'=>'about-meet-doctor'), $data);
        $site->msg('Meet the Doctor contents successfully updated.', 'success');

        //Specialities Section
        if(isset($_POST['title'], $_POST['srt'], $_POST['id'])){
            $title  = $_POST['title'];
            $srt    = $_POST['srt'];
            $ids    = $_POST['id'];
        
            foreach($ids as $i=>$dta){
                if($title[$i]!=''){
                    $sdata = array('title'=>$title[$i], 'srt'=>$srt[$i]!=''?$srt[$i]:NULL);
                    if($dta=='new'){
                       $db->insert('about_doctor_specialities', $sdata);
                    }else{
                        $db->update('about_doctor_specialities', array('id'=>$dta), $sdata);
                    }
                }
            }
        }

    }
    $site->redirect($site->adminurl.'about/physician/');
}

?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <?php include('operation.php');?>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="required form-label">Name</label>
                        <input type="text" name="name" data-type="string" data-label="Name" class="form-control" value="<?php echo $meetdoctor!=false?$meetdoctor->title:''?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control" value="<?php echo $meetdoctor!=false?$meetdoctor->subtitle:''?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label required">Image</label>
                                <input type="file" name="image" class="form-control" <?php echo $meetdoctor!=false && $meetdoctor->image!=''?'':'data-type="string"'?> accept="image/*">
                                <small>*Image Size 578px X 722px</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Specialization</label>
                        <input type="text" name="specialization" class="form-control" value="<?php echo $meetdoctor!=false?$meetdoctor->label:''?>">
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php 
                    if($meetdoctor!=false && $meetdoctor->image!=''){
                        ?>
                        <div class="mt-4 ms-5">
                            <img src="../uploads/about/<?php echo $meetdoctor->image?>" width="200">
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
                        <label class="form-label">Short Description</label>
                        <textarea class="form-control" name="description" rows="5"><?php echo $meetdoctor!=false?$meetdoctor->description:''?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table id="mainSpec" class="table">
                            <tr>
                                <th class="w-75"><strong class="required">Specialities</strong></th>
                                <th><strong>Order</strong></th>
                                <th></th>
                            </tr>
                            <?php
                            $getSpecialities = $db->get('about_doctor_specialities', array('#all'=>1, '#srt'=>'srt asc'));
                            if(!empty($getSpecialities->data)){
                                foreach($getSpecialities->data as $spc){
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control" name="title[]" value="<?php echo $spc->title?>" data-type="string" data-label="Speciality">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" name="srt[]" value="<?php echo $spc->srt?>">
                                        </td>
                                        <td class="text-center cursor-pointer">
                                            <i class="la la-trash text-danger fs-1 mt-2 Delespec" data-remove="<?php echo $spc->id?>"></i>
                                            <input type="hidden" name="id[]" value="<?php echo $spc->id?>">
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                <tr>
                                    <td class="w-75">
                                        <input type="text" class="form-control" name="title[]" value="" data-type="string" data-label="Speciality">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="srt[]" value="">
                                    </td>
                                    <td class="text-center cursor-pointer">
                                        <i class="la la-trash text-danger fs-1 mt-2 Delespec" data-remove=""></i>
                                        <input type="hidden" name="id[]" value="new">
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                        <span  type="button" class="badge badge-info" id="addMoreSpec">Add New + </span>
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
$account->addfooterjs('about', array($assetUrl.'pagejs/meet-the-doctor.js'));
?> 