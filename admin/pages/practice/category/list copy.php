<?php 
$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$kw = isset($_GET['kw'])?$site->esc($_GET['kw']):'';

if(isset($_GET['delete'])){
    $site->msg();
    $id= $site->esc($_GET['delete']);
    if(intval($id)>0){
        $db->delete('practice_form_categories', array('id'=>$id));    
        $site->msg('category successfully deleted.', 'success');
    }
    $site->redirect();
}
?>
<div class="row">
    <div class="col-md-12">
        <!--begin::Tables Widget 10-->
        <div class="card mb-5 mb-xl-8">
            <!--begin::Header-->
            <div class="card-header pt-5 mb-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-3 mb-1">Category</span>
                </h3>
                <div class="card-toolbar">
                    <a href="practice/category/modify/new/" class="btn btn-sm btn-primary">
                        <i class="ki-duotone ki-plus fs-2"></i> Add New Category
                    </a>
                </div>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-3">
                <div class="row mb-8">
                    <div class="col-md-12">
                        <!--begin::Search Form-->
                        <form class="align-items-center" method="GET" action="">
                            <div class="d-inline-block me-2 mb-3">
                                <div class="input-group input-group-sm input-group-solid w-500px ">
                                    <input type="text" class="form-control" name="kw" id="kw" value="<?php echo $kw!=''?$kw:''?>" placeholder="Search..." />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-search"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-inline-block mb-3">
                                <button class="btn btn-sm btn-primary me-2">Find</button>
                                <a href="practice/category/" class="text-primary">Clear All</a>
                            </div>
                        </form>
                        <!--end::Search Form-->
                    </div>
                </div>
                <!--begin::Table container-->
                <div class="table-responsive">
                    <?php
                    $urlStr = '';
                    $limit = 80;
                    $cond = array('#all'=>1, '#srt'=>'srt asc', '#cus'=>'1 ', '#limit'=>$limit, '#page'=>$page, '#show'=>1);
                    if($kw != '') {
                        $cond['#cus'].= " and (`title` like '%$kw%')";
                        $urlStr.='&kw='.$kw;
                    }
                    $getcat = $db->get('practice_form_categories', $cond, 'id, title, parentid, srt');

                    function renderCategoryRows($categories, $parentId = null, $level = 0){
                        foreach($categories as $cat){
                            if($cat->parentid == $parentId){
                                ?>
                                <tr>
                                    <td><?php echo $cat->parentid == ''?$cat->srt.'.':''?></td>
                                    <td><?php echo str_repeat('&nbsp;&nbsp;--&nbsp;&nbsp;', $level).' '.$cat->title?></td>
                                    <td class="text-end">

                                        <?php
                                        if($parentId != null){
                                            ?>
                                            <a href="practice/category/modify/<?php echo $cat->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category">
                                                <i class="ki-duotone ki-pencil fs-3 text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </a>
                                            <a href="practice/category/?delete=<?php echo $cat->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Category">
                                                <i class="ki-duotone ki-trash fs-3 text-danger">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                </i>
                                            </a>
                                            <?php
                                        }
                                        ?>

                                    </td>
                                </tr>
                                <?php
                                // Recursively render subcategories
                                renderCategoryRows($categories, $cat->id, $level + 1);
                            }
                        }
                    }
                    if(!empty($getcat->data)){
                        ?>
                        <!--begin::Table-->
                        <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                            <!--begin::Table head-->
                            <thead>
                                <tr class="fw-bold text-dark fs-6 fw-bolder">
                                    <th>#</th>
                                    <th>Category</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <!--end::Table head-->
                            <!--begin::Table body-->
                            <tbody>
                                <?php renderCategoryRows($getcat->data)?>
                            </tbody>
                            <!--end::Table body-->
                        </table>
                        <!--end::Table-->
                        <?php
                    }else{
                        ?>
                        <div class="text-center"><strong>No category added..</strong></div>
                        <?php
                    }
                    ?>
                </div>
                <!--end::Table container-->
                <div class="text-center">
                    <?php 
                    $site->pagination(array('total'=>$getcat->pages, 'current'=>$page, 'link'=>'practice/category/?pgn=%s'.$urlStr, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'btn btn-sm btn-hover-primary', 'liclass'=>'page-item'));
                    ?>
                </div>
            </div>
            <!--begin::Body-->
        </div>
        <!--end::Tables Widget 10-->
    </div>
</div>		