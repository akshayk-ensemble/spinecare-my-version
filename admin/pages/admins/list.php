<?php
$page = isset($_GET['pgn'])?intval($_GET['pgn']):0;
if(!$admin->have_access('sub-admin', $logged_user)){
    $site->redirect($site->adminurl.'dashboard/');
}

if(isset($_GET["delete"])){
    $id = $site->esc($_GET["delete"]);
    if(is_numeric($id)){
        $db->delete("admin", array("id"=>$id));
        $site->msg('Sub Admin removed.', 'success');
    }
    $site->redirect();
}
?>
<!--begin::Tables Widget 10-->
<div class="card mb-5 mb-xl-8">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Sub Admins Management</span>
        </h3>
        <div class="card-toolbar">
            <a href="admins/modify/new/" class="btn btn-sm btn-light-primary">
                <i class="ki-duotone ki-plus fs-2"></i> Add Sub Admin
            </a>
        </div>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-3">
        <!--begin::Table container-->
        <div class="table-responsive mb-8">
            <!--begin::Table-->
            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                <!--begin::Table head-->
                <thead>
                    <tr class="fw-bold text-dark fs-6 fw-bolder">
                        <th class="p-0 ">Name</th>
                        <th class="p-0 "></th>
                        <th class="p-0">Username</th>
                        <th class="p-0 text-right">Email</th>
                        <th class="p-0 text-right">Permissions</t>
                        <th class="p-0 text-right">Status</th>
                        <th class="p-0 text-right">Action</th>
                    </tr>
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody>
                    <?php 
                    $urlStr = '';
                    $limit = 20;
                    $qry = $db->get("admin", array('#cus'=>'role  NOT IN ("main-admin","staff")', '#srt'=>'name asc', '#all'=>'1', '#limit'=>$limit, '#page'=>$page),'name, email, active, id, access, role, username');
                    if(!empty($qry->data)){
                        foreach($qry->data as $obj){
                            $obj->access = $obj->access!=''?trim($obj->access,'|'):'';
                            ?>
                            <tr>
                                <td class="pl-0 py-4">
                                    <div class="symbol symbol-40 symbol-sm flex-shrink-0">
                                        <img src="../assests/images/avathar.jpg" class="align-self-center" width="40px" alt=""/>
                                    </div>
                                </td>
                                <td class="pl-0">
                                    <span class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg"><?php echo $obj->name; ?></span><br>
                                    <span class="text-muted"><?php echo ucwords(str_replace("-", " ", $obj->role)); ?></span>
                                </td>
                                <td class="pl-0">
                                    <?php echo $obj->username; ?>
                                </td>
                                <td class="text-right">
                                    <span class="text-dark-75 d-block font-weight-bold"><?php echo $obj->email; ?></span>
                                </td>
                                <td class="text-right">
                                    <span class="text-muted font-weight-500"><?php echo ucwords(str_replace('|', ', ', str_replace('-', ' ', $obj->access))) ?> <span>
                                </td>
                                <td class="text-right" id="block-id<?php echo $obj->id ?>">
                                    <?php
                                    echo $obj->active=='1'?'<span class="label label-lg label-light-success label-inline">Active</span>':'<span class="label label-lg label-light-danger label-inline">Blocked</span>';
                                    ?>
                                </td>
                                <td class="text-end">
                                    <!--<a href="javascript:;" data-id="<?php //echo $obj->id ?>" data-type="<?php //echo $obj->active ?>" class="btn btn-icon btn-bg-light btn-active-color-info btn-sm me-1 blockclass" data-bs-toggle="tooltip" data-bs-placement="top" title="Block Sub Admin">
                                        <i class="ki-duotone ki-eye fs-3 text-info">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </a>-->
                                    <a href="admins/modify/<?php echo $obj->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Details">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="admins/?delete=<?php echo $obj->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Sub Admin">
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
                    }else{
                        ?>
                        <tr>
                            <td colspan="7"><div class="text-center"><strong>No admin added..</strong></div></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Table container-->
        <div class="text-center">
            <?php 
            $site->pagination(array('total'=>$qry->pages, 'current'=>$page, 'link'=>'admins/?pgn=%s'.$urlStr, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'btn btn-sm btn-hover-primary', 'liclass'=>'page-item'));
            ?>
        </div>
    </div>
    <!--begin::Body-->
</div>
<!--end::Tables Widget 10-->
<?php 
$account->addfooterjs('admins', array($assetUrl.'js/subadmins.js'));
?>