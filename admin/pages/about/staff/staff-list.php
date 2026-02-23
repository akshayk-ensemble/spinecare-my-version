<?php 

if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $staff = $db->get('about_staffs', array('id'=>$id), 'image');
        $staff?$site->remove_file('uploads/our-staffs/'.$staff->image):'';
        $db->delete('about_staffs', array('id'=>$id));    
        $site->msg('Staff Removed Successfully.', 'success');
    }
    $site->redirect();
}       
?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Collaborating Provider </div>
            <div class="card-toolbar">
                <a class="btn btn-sm btn-primary" href="about/staff/staff-modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Collaborating Provider</a>
            </div>
        </div>
        <div class="card-body">
            <!--begin::Table container-->
            <div class="table-responsive">
                <?php   
                $getStaff = $db->get('about_staffs', array('#all'=>1, '#srt'=>'srt asc'));          
                if(!empty($getStaff->data)){
                    ?>
                    <!--begin::Table-->
                    <table class="table align-middle table-row-dashed fs-6 gy-5 simple_datatable">
                        <!--begin::Table head-->
                        <thead>
                            <tr class="fw-bold text-dark fs-6 fw-bolder">
                                <th>Image</th>
                                <th>Name</th>
                                <th>Speciality</th>
                                <th class="text-end w-25">Actions</th>
                            </tr>
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody>
                            <?php
                            foreach($getStaff->data as $stf){
                                $img = $stf->image==''?'../assests/images/no-image.jpg':'../uploads/our-staffs/'.$stf->image;
                                ?>
                                <tr>
                                    <td><img src="<?php echo $img?>" height="50"></td>
                                    <td><?php echo $stf->name?></td>
                                    <td><?php echo $stf->description?></td>
                                    <td class="text-end">
                                        <a href="about/staff/staff-modify/<?php echo $stf->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Staff">
                                            <i class="ki-duotone ki-pencil fs-3 text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </a>
                                        <a href="about/staff/?delete=<?php echo $stf->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Staff">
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
                    <?php
                }else{
                    ?>
                    <tr>
                        <td colspan="5"><div class="text-center"><strong>No collaborating provider added..</strong></div></td>
                    </tr>
                    <?php
                }
                ?>
                <!--end::Table-->
            </div>
            <!--end::Table container-->
        </div>      
    </div>
</form>

<?php
$account->addfooterjs('about', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>