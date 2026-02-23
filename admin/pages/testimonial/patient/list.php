<?php 
if(isset($_GET['delete'])){
    $site->msg();
    $id= $site->esc($_GET['delete']);
    if(intval($id)>0){
        $client = $db->get('testimonial', array('id'=>$id));
        $client?$site->remove_file('uploads/testimonial/'.$client->image):'';
        $db->delete('testimonial', array('id'=>$id));  
        $site->msg('Testimonial successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<style>
    .stars i{
        color: #F09000;
    }
</style>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Patient Testimonial</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="testimonial/patient/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Testimonial</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1 simple_datatable">
                <?php   
                $getClient = $db->get('testimonial', array('type'=>'patient', '#all'=>1, '#srt'=>'id desc'), 'id, description, name');          
                if(!empty($getClient->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <!--<th>Image</th>-->
                            <th class="w-25">Name</th>
                            <!--<th class="w-25">Rating</th>-->
                            <th>Review</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getClient->data as $cli){
                            //$img = $cli->image==''?'../assests/images/avathar.jpg':'../uploads/testimonial/'.$cli->image;
                            ?>
                            <tr>
                                <!--<td><img src="<?php //echo $img?>" alt="" width="50" height="50"></td>-->
                                <td><?php echo $cli->name?></td>
                                <!--<td>
                                    <div class="stars">
                                        <?php
                                        //for($i=0;$i<round($cli->title);$i++){
                                            ?>
                                            <i class="fa fa-star"></i>
                                            <?php
                                        //}
                                        ?>
                                    </div>
                                </td>-->
                                <td><?php echo $site->more($cli->description, 60)?></td>
                                <td class="text-end">
                                    <a href="testimonial/patient/modify/<?php echo $cli->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Testimonial">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="testimonial/patient/?delete=<?php echo $cli->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Testimonial">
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
                        <td colspan="5"><div><strong>No testimonial added..</strong></div></td>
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
$account->addfooterjs('testimonial', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>