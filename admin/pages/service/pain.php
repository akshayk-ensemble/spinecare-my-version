<?php 
$procedure = $db->get('contents', array('type'=>'about-service-procedure'));
if($procedure==false){
    $site->redirect($site->adminurl);
}

if(isset($_POST['title'], $_POST['submit'])){
    $title      = $site->esc($_POST['title']);
    $section1   = $site->esc($_POST['section1']);
    $section2   = $site->esc($_POST['section2']);
    $section3   = $site->esc($_POST['section3']);
    $section4   = $site->esc($_POST['section4']);
    $section5   = $site->esc($_POST['section5']);
    $site->msg('Error ocuured.');

    if($title!=''){
        $data = array('title'=>$title, 'subtitle'=>$section1, 'image'=>$section2, 'description'=>$section3, 'label'=>$section4, 'link'=>$section5);
        $db->update('contents',array('type'=>'about-service-procedure'), $data);
        $site->msg('Pain Procedures successfully updated.', 'success');
    }
    $site->redirect($site->adminurl.'service/pain/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Pain Procedures</div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="required form-label">Title</label>
                        <input type="text" name="title" data-type="string" data-label="Title"  class="form-control" value="<?php echo $procedure!=false?$procedure->title:''?>">
                    </div>
                </div>
            </div>
            <div class="separator separator-dashed my-5"></div>
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Section - 1</label>
                        <textarea class="editorsmall" name="section1"><?php echo $procedure!=false?$procedure->subtitle:''?></textarea>
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Section - 2</label>
                        <textarea class="editorsmall" name="section2"><?php echo $procedure!=false?$procedure->image:''?></textarea>
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Section - 3</label>
                        <textarea class="editorsmall" name="section3"><?php echo $procedure!=false?$procedure->description:''?></textarea>
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Section - 4</label>
                        <textarea class="editorsmall" name="section4"><?php echo $procedure!=false?$procedure->label:''?></textarea>
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label">Section - 5</label>
                        <textarea class="editorsmall" name="section5"><?php echo $procedure!=false?$procedure->link:''?></textarea>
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
$account->addfooterjs('service', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?> 