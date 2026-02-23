<?php
$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$kw = isset($_GET['kw'])?$site->esc($_GET['kw']):'';
$ct = isset($_GET['ct'])?$site->esc($_GET['ct']):'';

if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('pages', array('id'=>$id)); 
        $db->delete('service_condition', array('pageid'=>$id));  
        $site->msg('Conditions we treat successfully deleted.', 'success');
    }
    $site->redirect();
}

$urlStr = '';
$limit = 20;
$data =  array('#join'=>'join service_condition as s on s.pageid=p.id join service_condition_category as c on c.id=s.catid', 'p.type'=>'condition', '#cus'=>'1 ', '#all'=>1, '#srt'=>'p.id desc', '#limit'=>$limit, '#page'=>$page);
if($kw!=''){
    $data['#cus'].= " and (`p`.`heading` like '%$kw%') ";
    $urlStr.='&kw='.$kw;
}  
if($ct!=''){
    $data['s.catid'] = $ct;
    $urlStr.='&ct='.$ct;
}
$getCondition = $db->get('[pages=p]', $data, 'p.id, p.heading, c.title as category');
?>
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Conditions we treat</div>
        <div class="card-toolbar">
            <a class="btn btn-sm btn-success me-3" href="service/condition/content/">Title Content</a>
            <a class="btn btn-sm btn-info me-3" href="service/condition/category/"><i class="ki-duotone ki-plus fs-2"></i>Category</a>
            <a class="btn btn-sm btn-primary" href="service/condition/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Condition</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-8">
            <div class="col-md-12">
                <!--begin::Search Form-->
                <form class="align-items-center" method="GET" action="">
                    <div class="d-inline-block me-2 mb-3">
                        <div class="input-group input-group-sm input-group-solid w-250px ">
                            <input type="text" class="form-control" name="kw" id="kw" value="<?php echo $kw!=''?$kw:''?>" placeholder="Search..." />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-inline-block me-2 mb-3">
                        <select name="ct" data-control="select2" data-hide-search="false" class="w-300px form-select form-select-sm" data-placeholder="Category">
                            <option value=""></option>
                            <?php
                            $category = $db->get('service_condition_category', array('#all'=>1, '#srt'=>'srt asc'), 'title, id');
                            foreach($category->data as $cate){
                                ?>
                                <option value="<?php echo $cate->id?>" <?php echo $ct==$cate->id?'selected':''?>><?php echo $cate->title?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="d-inline-block mb-3">
                        <button class="btn btn-sm btn-primary me-2">Find</button>
                        <a href="service/condition/" class="text-primary">Clear All</a>
                    </div>
                </form>
                <!--end::Search Form-->
            </div>
        </div>
        <!--begin::Table container-->
        <div class="table-responsive">
            <?php             
            if(!empty($getCondition->data)){
                ?>
                <!--begin::Table-->
                <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th>Title</th>
                            <th>Category</th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getCondition->data as $cond){
                            ?>
                            <tr>
                                <td><?php echo $cond->heading?></td>
                                <td><?php echo $cond->category?></td>
                                <td class="text-end">
                                    <a href="service/condition/modify/<?php echo $cond->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Condition">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="service/condition/?delete=<?php echo $cond->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Condition">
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
                <tr>
                    <td colspan="5"><div><strong>No conditions added..</strong></div></td>
                </tr>
                <?php
            }
            ?>
        </div>
        <!--end::Table container-->
        <div class="text-center">
            <?php 
            $site->pagination(array('total'=>$getCondition->pages, 'current'=>$page, 'link'=>'service/condition/?pgn=%s'.$urlStr, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'btn btn-sm btn-hover-primary', 'liclass'=>'page-item'));
            ?>
        </div>
    </div>
</div>