<?php
$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$kw = isset($_GET['kw'])?$site->esc($_GET['kw']):'';
$ct = isset($_GET['ct'])?$site->esc($_GET['ct']):'';

if(isset($_GET['delete'])){
    $site->msg();
    $id = $site->esc($_GET['delete']);
    if(intval($id)>0){
        $form = $db->get('practice_forms', array('id'=>$id), 'file');
        $form?$site->remove_file('uploads/practice-form/'.$form->file):'';
        $db->delete('practice_forms', array('id'=>$id));    
        $site->msg('Form Removed Successfully.', 'success');
    }
    $site->redirect();
}
?>
<div class="card shadow-sm">
    <!--begin::Header-->
    <div class="card-header pt-5 mb-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Form List</span>
        </h3>
        <div class="card-toolbar">
            <a href="practice/form/modify/new/" class="btn btn-sm btn-primary">
                <i class="ki-duotone ki-plus fs-2"></i> Add New Form
            </a>
        </div>
    </div>
    <!--end::Header-->
    <div class="card-body">
        <div class="row mb-8">
            <div class="col-md-12">
                <!--begin::Search Form-->
                <form class="align-items-center" method="GET" action="">
                    <div class="d-inline-block me-2 mb-3">
                        <div class="input-group input-group-sm input-group-solid w-300px ">
                            <input type="text" class="form-control" name="kw" id="kw" value="<?php echo $kw!=''?$kw:''?>" placeholder="Search..." />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-inline-block me-2 mb-3">
                        <select name="ct" data-control="select2" data-hide-search="false" class="w-400px form-select form-select-solid form-select-sm" data-placeholder="Choose Category">
                            <option value=""></option>
                            <?php
                            function renderCategoryOptions($categories, $parentId = null, $level = 0, $selectedCategoryId = false) {
                                foreach($categories as $cat){
                                    if($cat->parentid == $parentId){ // Match categories with the current parent
                                        ?>
                                        <option value="<?php echo $cat->id?>" <?php echo $selectedCategoryId == $cat->id?'selected':''?>>
                                            <?php echo str_repeat('&nbsp;&nbsp;--&nbsp;&nbsp;', $level).' '.$cat->title?>
                                        </option>
                                        <?php
                                        // Recursively render subcategories
                                        renderCategoryOptions($categories, $cat->id, $level+1, $selectedCategoryId);
                                    }
                                }
                            }

                            // Fetch all categories
                            $categories = $db->get('practice_form_categories', array('#all'=>1, '#srt'=>'srt asc'), 'title, id, parentid');
                            if(!empty($categories->data)) {
                                renderCategoryOptions($categories->data, null, 0, $ct!=''?$ct:false);
                            }
                            ?>
                        </select>
                    </div>
                    <div class="d-inline-block mb-3">
                        <button class="btn btn-sm btn-primary me-2">Find</button>
                        <a href="practice/form/" class="text-primary">Clear All</a>
                    </div>
                </form>
                <!--end::Search Form-->
            </div>
        </div>
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                <?php  
                $urlStr = '';
                $limit = 30;
                $cond = array('#join'=>'join practice_form_categories as c on c.id=f.catid', '#all'=>1, '#srt'=>'id desc', '#cus'=>'1 ', '#limit'=>$limit, '#page'=>$page);
                if($kw!='') {
                    $cond['#cus'].= " and (`f`.`title` like '%$kw%')";
                    $urlStr.='&kw='.$kw;
                }
                if($ct!='') {
                    $cond['f.catid'] = $ct;
                    $urlStr.='&ct='.$ct;
                }
                $getForms = $db->get('[practice_forms=f]', $cond, 'f.id, f.title, c.title as category, f.file');
                if(!empty($getForms->data)){
                    ?>
                    <!--begin::Table head-->
                    <thead>
                        <tr class="fw-bold text-dark fs-6 fw-bolder">
                            <th class="w-50">Title</th>
                            <th class="w-25">Category</th>
                            <th class="text-end"></th>
                            <th class="text-end w-25">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        <?php
                        foreach($getForms->data as $frm){
                            ?>
                            <tr>
                                <td><?php echo $frm->title?></td>
                                <td><?php echo $frm->category?></td>
                                <td>
                                    <?php
                                    if($frm->file!=''){
                                        ?>
                                        <a href="../uploads/practice-form/<?php echo $frm->file?>" target="_blank" class="badge bg-warning ms-4 mt-2">View File</a>
                                        <?php
                                    }
                                    ?>
                                </td>
                                <td class="text-end">
                                    <a href="practice/form/modify/<?php echo $frm->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Partner">
                                        <i class="ki-duotone ki-pencil fs-3 text-primary">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <a href="practice/form/?delete=<?php echo $frm->id?>" onclick="return confirm('Are you sure ?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Partner">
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
                    <div class="text-center"><strong>No form added..</strong></div>
                    <?php
                }
                ?>
            </table>
            <!--end::Table-->
            <div class="text-center">
                <?php 
                $site->pagination(array('total'=>$getForms->pages, 'current'=>$page, 'link'=>'practice/form/?pgn=%s'.$urlStr, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'btn btn-sm btn-hover-primary', 'liclass'=>'page-item'));
                ?>
            </div>
        </div>
        <!--end::Table container-->
    </div>     
</div>