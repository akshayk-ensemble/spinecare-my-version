<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id= $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('blogcategories', array('id'=>$id));    
        $site->msg('category is successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<div class="row">
    <div class="col-md-8">
        <!--begin::Tables Widget 10-->
        <div class="card mb-5 mb-xl-8">
            <!--begin::Header-->
            <div class="card-header pt-5 mb-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-3 mb-1">Blog Category</span>
                </h3>
                <div class="card-toolbar">
                    <a href="blog/category/modify/new/" class="btn btn-sm btn-primary">
                        <i class="ki-duotone ki-plus fs-2"></i> Add New
                    </a>
                </div>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-3">
                <!--begin::Table container-->
                <div class="table-responsive">
                    <!--begin::Table-->
                    <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                        <?php   
                        $getcat = $db->get('blogcategories', array('#all'=>1));          
                        if(!empty($getcat->data)){
                            ?>
                            <!--begin::Table head-->
                            <thead>
                                <tr class="fw-bold text-dark fs-6 fw-bolder">
                                    <th>Category</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <!--end::Table head-->
                            <!--begin::Table body-->
                            <tbody>
                                <?php
                                foreach($getcat->data as $cat){
                                    ?>
                                    <tr>
                                        <td><?php echo $cat->category?></td>
                                        <td class="text-end">
                                            <a href="blog/category/modify/<?php echo $cat->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category">
                                                <i class="ki-duotone ki-pencil fs-3 text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </a>
                                            <a href="blog/category/?delete=<?php echo $cat->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Category">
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
                            <?php
                        }else{
                            ?>
                            <tr>
                                <td colspan="5"><div class="text-center"><strong>No Category added..</strong></div></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </table>
                    <!--end::Table-->
                </div>
                <!--end::Table container-->
            </div>
            <!--begin::Body-->
        </div>
        <!--end::Tables Widget 10-->
    </div>
</div>		