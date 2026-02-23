<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id= $site->esc($_GET['delete']);
    if(intval($id)>0){
        $blog = $db->get('blog', array('pageid'=>$id),'image');
        $blog?$site->remove_file('uploads/blogs/'.$blog->image):'';
        $blog?$site->remove_file('uploads/blogs/'.$site->get_file_variation($blog->image, '305x127')):'';
        $db->delete('pages', array('id'=>$id));
        $site->msg('Physician Blog successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header ">
        <div class="card-title">Physician Blog</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="blog/physician/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Blog</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 simple_datatable">
                <?php   
                $getpage = $db->get('[pages=p]', array('#join'=>'join blog as b on b.pageid=p.id', '#all'=>1, 'p.type'=>'blog', 'b.type'=>'physician', '#srt'=>'p.id desc'), 'p.id, p.heading, b.image, b.description');          
                if(!empty($getpage->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Image</th>
                            <th class="w-25">Title</th>
                            <th class="w-50">Blog Content</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getpage->data as $page){
                            $img = $page->image==''?'../assests/images/no-image.jpg':'../uploads/blogs/'.$page->image;
                            ?>
                            <tr>
                                <td><img src="<?php echo $img?>" height="50"></td>
                                <td><?php echo $page->heading?></td>
                                <td><?php echo $page->description==''?'-':$site->more($page->description)?></td>
                                <td class="text-end">
                                    <a href="blog/physician/modify/<?php echo $page->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Blog">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="blog/physician/?delete=<?php echo $page->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Blog">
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
                        <td colspan="5"><div class="text-center"><strong>No blogs added..</strong></div></td>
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
$account->addfooterjs('blog', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>