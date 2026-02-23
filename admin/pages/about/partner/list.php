<?php

//Our Partners Section
if(isset($_POST['title'], $_POST['link'], $_POST['srt'], $_POST['id'])){
    $title  = $_POST['title'];
    $link   = $_POST['link'];
    $srt    = $_POST['srt'];
    $ids    = $_POST['id'];

    foreach($ids as $i=>$dta){
        if($title[$i]!=''){
            $sdata = array('title'=>$title[$i], 'link'=>$link[$i], 'srt'=>$srt[$i]!=''?$srt[$i]:NULL);
            if($dta=='new'){
               $db->insert('about_our_partners', $sdata);
            }else{
                $db->update('about_our_partners', array('id'=>$dta), $sdata);
            }
        }
    }
    $site->msg('Partner List Successfully Updated', 'success');
    $site->redirect($site->adminurl.'about/partner/partner-list/');
}

?>
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Partner List</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-primary" href="about/partner/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Partner</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 simple_datatable">
                <?php   
                $getPartners = $db->get('about_our_partners', array('#all'=>1, '#srt'=>'srt asc'));
                if(!empty($getPartners->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getPartners->data as $prt){
                            $img = $prt->image==''?'../assests/images/no-image.jpg':'../uploads/our-partners/'.$prt->image;
                            ?>
                            <tr>
                                <td><?php echo $prt->srt?></td>
                                <td><img src="<?php echo $img?>" height="50"></td>
                                <td><?php echo $prt->title?></td>
                                <td class="text-end">
                                    <a href="about/partner/modify/<?php echo $prt->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Partner">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="about/partner/?delete=<?php echo $prt->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Partner">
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
                        <td colspan="5"><div class="text-center"><strong>No partner added..</strong></div></td>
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
$account->addfooterjs('about', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>