<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$is_new = $id =='new';
$page = $db->get('pages', array('id'=>$id));
if($id!='new' && $page==false){
    $site->redirect($site->adminurl.'media/gallery/');
}
$gallery = $db->get('media', array('pageid'=>$id));
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <?php include('operation.php') ?>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <!--begin::Input group-->
                    <div class="fv-row">
                        <!--begin::Dropzone-->
                        <div class="dropzone" id="kt_dropzonejs_example_1">
                            <!--begin::Message-->
                            <div class="dz-message needsclick">
                                <i class="ki-duotone ki-file-up fs-3x text-primary"><span class="path1"></span><span class="path2"></span></i>

                                <!--begin::Info-->
                                <div class="ms-4">
                                    <h3 class="fs-5 fw-bold text-gray-900 mb-1">Drop files here or click to upload.</h3>
                                    <span class="fs-7 fw-semibold text-gray-500">Upload up to 10 files</span>
                                </div>
                                <!--end::Info-->
                            </div>
                        </div>
                        <!--end::Dropzone-->
                        <small>*Image size is 1200px x 800px</small>
                    </div>
                    <!--end::Input group-->
                </div>
                <div class="separator separator-dashed my-10"></div>
                <div class="col-lg-12">
                    <?php 
                    $getImage = $db->get('media_gallery_images', array('pageid'=>$id, '#all'=>1));
                    foreach($getImage->data as $img){
                        ?>
                        <div class="symbol symbol-150px me-5">
                            <div class="symbol-label" style="background-image:url('../uploads/gallery-images/<?php echo $img->image?>')"></div>
                            <span class="symbol-badge badge badge-circle bg-danger cursor-pointer start-100 delImg confirm" data-id="<?php echo $img->id?>" data-toggle="tooltip" title="" data-original-title="Remove Image"><i class="fa fa-trash icon-sm text-white"></i></span>
                        </div>
                        <?php 
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-sm btn-primary me-2">Submit</button>
        </div>
    </div>
</form> 
<script type="text/javascript">
    var id='<?php echo $page->id?>';
</script> 
<?php 
$account->addfooterjs('media', array($assetUrl.'pagejs/gallery.js'));
?> 
<!--end::Form-->