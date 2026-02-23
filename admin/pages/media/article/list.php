<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id= $site->esc($_GET['delete']);
    if(intval($id)>0){
        $gallery = $db->get('pages', array('id'=>$id));
        $galimage = $db->get('media', array('pageid'=>$id), 'image');
        $galimage?$site->remove_file('uploads/media/'.$galimage->image):'';
        $db->delete('media', array('pageid'=>$id));  
        $db->delete('pages', array('id'=>$id)); 
        $site->msg('Article successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Article</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="media/article/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Article</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                <?php   
                $getArticle = $db->get('[pages=p]', array('#join'=>'join media as m on m.pageid=p.id', 'm.type'=>'article', '#all'=>1, '#srt'=>'m.created_at desc'), 'p.id, m.description, p.heading, m.image, m.priority');          
                if(!empty($getArticle->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <!--<th>#</th>-->
                            <th>Image</th>
                            <th class="w-25">Title</th>
                            <th></th>
                            <th>Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getArticle->data as $art){
                            $img = $art->image==''?'../assests/images/avathar.jpg':'../uploads/media/'.$art->image;
                            ?>
                            <tr>
                                <!--<td><?php //echo $art->srt?></td>-->
                                <td>
                                    <div class="symbol symbol-50">
                                        <img src="<?php echo $img?>">
                                    </div>
                                </td>
                                <td><?php echo $art->heading?></td>
                                <td>
                                    <?php echo $art->priority==1?'<i class="ki-solid ki-flag fs-2 text-success" data-bs-toggle="tooltip" data-bs-placement="top"data-bs-original-title="Highlight">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>':''?>
                                </td>
                                <td><?php echo $site->more($art->description, 60)?></td>
                                <td class="text-end">
                                    <a href="media/article/modify/<?php echo $art->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Article">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="media/article/?delete=<?php echo $art->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Article">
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
                        <td colspan="5"><div><strong>No articles added..</strong></div></td>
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
<?php
$account->addfooterjs('media', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>