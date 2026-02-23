<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$faq = $db->get('faq', array('id'=>$id));
if($id!='new' && $faq==false){
    $site->redirect($site->adminurl.'faq/patient/');
}
$is_new = $id =='new';

if(isset($_POST['title'], $_POST['description'], $_POST['order'])){
    $title  = $site->esc($_POST['title']);
    $desc   = $site->esc($_POST['description']);
    $order  = $site->esc($_POST['order']);
    $site->msg('Error ocuured.');

    if($title!='' && $desc!='' && $order!=''){
        $data = array('title'=>$title, 'description'=>$desc, 'srt'=>$order, 'type'=>'patient-education');

        if($is_new){
            $id = $db->insert('faq', $data);
            $site->msg('FAQ successfully added.', 'success');
        }else{
            $db->update('faq', array('id'=>$id), $data);
            $site->msg('FAQ successfully updated.', 'success');
        }  
    }
    $site->redirect($site->adminurl.'faq/patient/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header"> 
            <div class="card-title">Patient FAQ</div>
            <div class="card-toolbar">
                <?php 
                echo '<a href="faq/patient/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                if(!$is_new){
                    echo '<a href="faq/patient/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"> </i> Add New FAQ</a>';
                }
                ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-10">
                    <div class="mb-4">
                        <label class="required form-label">Question</label>
                        <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $faq!=false?$faq->title:''?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-4">
                        <label class="required form-label">Order</label>
                        <input type="text" name="order" class="form-control" data-type="string" data-label="Order" value="<?php echo $faq!=false?$faq->srt:''?>">
                    </div>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="required form-label">Answer</label>
                        <textarea class="editorsmall" name="description" data-type="string" data-label="Description" rows="4"><?php echo $faq!=false?$faq->description:''?></textarea>
                    </div>
                </div>
            </div>
            <div class="text-center ">
                <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
            </div>
        </div>
    </div>
</form>

<?php 
$account->addfooterjs('faq', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?>