<?php
if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('forum_tags', array('id'=>$id));    
        $site->msg('Tag Removed Successfully.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="card shadow-sm">
    <!--begin::Header-->
    <div class="card-header pt-5 mb-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Forum Tag List</span>
        </h3>
        <div class="card-toolbar">
            <a href="practice/tag/modify/new/" class="btn btn-sm btn-primary">
                <i class="ki-duotone ki-plus fs-2"></i> Add New Tag
            </a>
        </div>
    </div>
    <!--end::Header-->
    <div class="card-body">
        <!--begin::Table container-->
        <div class="row">
            <div class="col-md-12">
                <?php 
                $getTags = $db->get('forum_tags', array('#all'=>1, '#srt'=>'srt asc'), 'id, title, srt');
                if(!empty($getTags->data)){
                    ?>
                    <div class="table-responsive">
                        <!--begin::Table-->
                        <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                            <!--begin::Table head-->
                            <thead>
                                <tr class="fw-bold text-dark fs-6 fw-bolder">
                                    <th>#</th>
                                    <th>Title</th>
                                    <th class="text-end w-25">Actions</th>
                                </tr>
                            </thead>
                            <!--end::Table head-->
                            <!--begin::Table body-->
                            <tbody>
                                <?php
                                foreach($getTags->data as $tag){
                                    ?>
                                    <tr>
                                        <td><?php echo $tag->srt?></td>
                                        <td><?php echo $tag->title?></td>
                                        <td class="text-end">
                                            <a href="practice/tag/modify/<?php echo $tag->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Tag">
                                                <i class="ki-duotone ki-pencil fs-3 text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </a>
                                            <a href="practice/tag/?delete=<?php echo $tag->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Tag">
                                                <i class="ki-duotone ki-trash fs-3 text-danger">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                </i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                            <!--end::Table body-->
                        </table>
                        <!--end::Table-->
                    </div>
                    <?php
                }else{
                    ?>
                    <div class="text-center"><strong>No tag added..</strong></div>
                    <?php
                }
                ?>
            </div>
        </div>
        <!--end::Table container-->
    </div>     
</div>

<?php
$account->addfooterjs('practice', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>