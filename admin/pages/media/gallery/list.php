<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id= $site->esc($_GET['delete']);
    if(intval($id)>0){
        $galimage = $db->get('media_gallery_images', array('pageid'=>$id, '#all'=>1), 'image');
        if(!empty($galimage->data)){
            foreach($galimage->data as $img){
                $site->remove_file('uploads/media-gallery/'.$img->image);
            }
        }
        $db->delete('media', array('pageid'=>$id));  
        $db->delete('media_gallery_images', array('pageid'=>$id)); 
        $site->msg('Gallery successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Gallery</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="media/gallery/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Gallery</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <?php   
            $getGallery = $db->get('[pages=p]', array('#join'=>'join media as m on m.pageid=p.id', 'm.type'=>'gallery', '#all'=>1, '#srt'=>'m.created_at desc'), 'p.id, p.heading, m.description, m.priority');          
            if(!empty($getGallery->data)){
                ?>
                <!--begin::Table-->
                <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <!--<th>#</th>-->
                            <th class="w-25">Title</th>
                            <th></th>
                            <th class="w-50">Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getGallery->data as $gal){
                            ?>
                            <tr>
                                <!--<td><?php //echo $gal->srt?></td>-->
                                <td><?php echo $gal->heading?></td>
                                <td>
                                    <?php echo $gal->priority==1?'<i class="ki-solid ki-flag fs-2 text-success" data-bs-toggle="tooltip" data-bs-placement="top"data-bs-original-title="Highlight">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>':''?>
                                </td>
                                <td><?php echo $site->more($gal->description, 80)?></td>
                                <td class="text-end">
                                    <a href="media/gallery/modify/<?php echo $gal->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Gallery">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="media/gallery/?delete=<?php echo $gal->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Gallery">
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
                <div class="text-center">
                    <div><strong>No galleries added..</strong></div>
                </div>
                <?php
            }
            ?>
        </div>
        <!--end::Table container-->
    </div>                            
</div>	
<?php
$account->addfooterjs('media', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>