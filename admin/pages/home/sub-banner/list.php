<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $banner = $db->get('home_subbanner', array('id'=>$id), 'bimage, fimage');
        $banner?$site->remove_file('uploads/home/'.$banner->bimage):'';
        $banner?$site->remove_file('uploads/home/'.$banner->fimage):'';
        $db->delete('home_subbanner', array('id'=>$id));  
        $site->msg('Sub Banner successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Sub Banner list</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="home/sub-banner/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Banner</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                <?php   
                $getBanner = $db->get('home_subbanner', array('#all'=>1, '#srt'=>'srt asc'), 'id, title, description, bimage, srt');          
                if(!empty($getBanner->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>#</th>
                            <th class="">Image</th>
                            <th class="w-25">Title</th>
                            <th>Description</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getBanner->data as $ban){
                            $img = $ban->bimage!=''?'../uploads/home/'.$ban->bimage:'../assests/images/no-image.jpg';
                            ?>
                            <tr>
                                <td><?php echo $ban->srt?></td>
                                <td>
                                    <div class="symbol symbol-50">
                                        <img src="<?php echo $img?>">
                                    </div>
                                </td>
                                <td><?php echo $ban->title?></td>
                                <td><?php echo $site->more($ban->description, 100)?></td>
                                <td class="text-end">
                                    <a href="home/sub-banner/modify/<?php echo $ban->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Banner">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="home/sub-banner/?delete=<?php echo $ban->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Banner">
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
                        <td colspan="5"><div><strong>No banner added..</strong></div></td>
                    </tr>
                    <?php
                }
                ?>
            </table>
            <!--end::Table-->
        </div>
        <!--end::Table container-->
    </div>                            
</div>	