<?php
if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('service_condition_category', array('id'=>$id));    
        $site->msg('Category Removed Successfully.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Category List</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-success" href="service/condition/"><i class="fas fa-backward"></i> Back</a>
            <a class="btn btn-sm btn-primary ms-2" href="service/condition/category/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Category</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <?php   
            $getCategory = $db->get('service_condition_category', array('#all'=>1, '#srt'=>'srt asc'), 'id, title');
            if(!empty($getCategory->data)){
                ?>
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5 simple_datatable">
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Title</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getCategory->data as $cat){
                            ?>
                            <tr>
                                <td><?php echo $cat->title?></td>
                                <td class="text-end">
                                    <a href="service/condition/category/modify/<?php echo $cat->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="service/condition/category/?delete=<?php echo $cat->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Category">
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
                <?php
            }else{
                ?>
                <tr>
                    <td colspan="5"><div class="text-center"><strong>No category added..</strong></div></td>
                </tr>
                <?php
            }
            ?>
        </div>
        <!--end::Table container-->
    </div>     
</div>

<?php
$account->addfooterjs('service', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>