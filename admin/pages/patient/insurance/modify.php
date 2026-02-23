<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$insurance = $db->get('contents', array('id'=>$id, 'type'=>'insurance'));
if($id!='new' && $insurance==false){
    $site->redirect($site->adminurl.'patient/insurance/');
}
$is_new = $id =='new';

if(isset($_POST['title'], $_POST['order'])){
    $title  = $site->esc($_POST['title']);
    $order  = $site->esc($_POST['order']);
    $order  = $order!=''?$order:NULL;
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'srt'=>$order, 'type'=>'insurance');

        if(isset($_FILES['image'])){
            $file = $_FILES['image'];
            if($file['name']!=''){
                $newimg = $site->upload_img($file, 'insurance', 'random', 400, 200, true);
                $data['image'] = $newimg;
                $newimg?$site->remove_file('uploads/insurance/'.$insurance->image):'';
            }
        }

        if($is_new){
            $id = $db->insert('contents', $data);
            $site->msg('Insurance successfully added.', 'success');
        }else{
            $db->update('contents', array('id'=>$id), $data);
            $site->msg('Insurance successfully updated.', 'success');
        }  

        //Specialities Section
        if(isset($_POST['institle'], $_POST['inspcp'], $_POST['id'])){
            $institle   = $_POST['institle'];
            $inspcp     = $_POST['inspcp'];
            $ids        = $_POST['id'];
        
            foreach($ids as $i=>$dta){
                if($institle[$i]!=''){
                    $sdata = array('insurid'=>$id, 'title'=>$institle[$i], 'pcp_referral'=>$inspcp[$i]!=''?$inspcp[$i]:NULL);
                    if($dta=='new'){
                       $db->insert('insurance_we_accept', $sdata);
                    }else{
                        $db->update('insurance_we_accept', array('id'=>$dta), $sdata);
                    }
                }
            }
        }
    }
    $site->redirect($site->adminurl.'patient/insurance/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header"> 
            <div class="card-title"><?php echo $is_new?'Add ':'Edit '?>Insurance</div>
            <div class="card-toolbar">
                <?php 
                echo '<a href="patient/insurance/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                if(!$is_new){
                    echo '<a href="patient/insurance/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"> </i> Add New Insurance</a>';
                }
                ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="row mb-3">
                        <div class="col-md-10">
                            <div class="mb-4">
                                <label class="required form-label">Title</label>
                                <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $insurance!=false?$insurance->title:''?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-4">
                                <label class="form-label">Order</label>
                                <input type="number" name="order" class="form-control" value="<?php echo $insurance!=false?$insurance->srt:''?>">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="required form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" <?php echo $insurance==false?'data-type="string"':''?> data-label="Image">
                                <small>*Image Size 400px X 200px</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php 
                    if($insurance!=false && $insurance->image!=''){
                        ?>
                        <div class="mt-5 ms-3">
                            <img src="../uploads/insurance/<?php echo $insurance->image?>" width="200">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="separator separator-dashed my-5"></div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table id="mainSpec" class="table">
                            <tr>
                                <th class="w-75"><strong class="required">Title</strong></th>
                                <th><strong>PCP Referral Required</strong></th>
                                <th></th>
                            </tr>
                            <?php
                            $acceptedInsurances = $db->get('insurance_we_accept', array('insurid'=>$id, '#all'=>1));
                            if(!empty($acceptedInsurances->data)){
                                foreach($acceptedInsurances->data as $acpt){
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control" name="institle[]" value="<?php echo $acpt->title?>" data-type="string" data-label="Title">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="inspcp[]" value="<?php echo $acpt->pcp_referral?>">
                                        </td>
                                        <td class="text-center cursor-pointer">
                                            <i class="la la-trash text-danger fs-1 mt-2 Delespec" data-remove="<?php echo $acpt->id?>"></i>
                                            <input type="hidden" name="id[]" value="<?php echo $acpt->id?>">
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                <tr>
                                    <td class="w-75">
                                        <input type="text" class="form-control" name="institle[]" value="" data-type="string" data-label="Title">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="inspcp[]" value="">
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
$account->addfooterjs('patient', array($assetUrl.'pagejs/insurance.js'));
?> 