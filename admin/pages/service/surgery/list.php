<?php
if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('pages', array('id'=>$id)); 
        $db->delete('about_surgeries', array('pageid'=>$id));  
        $site->msg('Surgeries we do successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Surgeries we do</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="service/surgery/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Surgery</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                <?php   
                $getSurgery = $db->get('[pages=p]', array('#join'=>'join about_surgeries as s on s.pageid=p.id', 'type'=>'service', '#all'=>1, '#srt'=>'p.id desc'), 'p.id, p.heading');          
                if(!empty($getSurgery->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <!--<th>#</th>-->
                            <th>Title</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getSurgery->data as $sur){
                            ?>
                            <tr>
                                <!--<td><?php //echo $sur->srt?></td>-->
                                <td><?php echo $sur->heading?></td>
                                <td class="text-end">
                                    <a href="service/surgery/modify/<?php echo $sur->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Surgery">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="service/surgery/?delete=<?php echo $sur->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Surgery">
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
                        <td colspan="5"><div><strong>No surgeries added..</strong></div></td>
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
$account->addfooterjs('service', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>