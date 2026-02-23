<?php 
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

                <!--begin::Accordion container-->
                <div class="accordion" id="categoriesAccordion">
                    <?php
                    $getcat = $db->get('practice_form_categories', array('#all'=>1, '#srt'=>'srt asc', '#cus'=>'1 '), 'id, title, parentid, srt');

                    // Function to render all subcategories in the previous design
                    function renderCategoryRows($categories, $parentId = null, $level = 0){
                        foreach($categories as $cat){
                            if($cat->parentid == $parentId){
                                ?>
                                <tr>
                                    <td></td>
                                    <td><?php echo str_repeat('&nbsp;&nbsp;--&nbsp;&nbsp;', $level).' '.$cat->title?></td>
                                    <td class="text-end">
                                        <a href="practice/category/modify/<?php echo $cat->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category">
                                            <i class="ki-duotone ki-pencil fs-3 text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </a>
                                        <a href="practice/category/?delete=<?php echo $cat->id?>" onclick="return confirm('Are you sure?');" class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Category">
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
                                // Recursively render deeper levels of subcategories
                                renderCategoryRows($categories, $cat->id, $level + 1);
                            }
                        }
                    }

                    if(!empty($getcat->data)){
                        foreach($getcat->data as $cat){
                            if($cat->parentid == null){
                                ?>
                                <div class="accordion-item mb-5" style="border: 1px solid green;border-radius: 0px;margin-bottom: 25px;">
                                    <h2 class="accordion-header" id="heading-<?php echo $cat->id?>">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $cat->id?>" aria-expanded="true" aria-controls="collapse-<?php echo $cat->id?>" style="color:black;font-size: 18px;font-weight: 600;">
                                            <?php echo $cat->title?>
                                        </button>
                                    </h2>
                                    <div id="collapse-<?php echo $cat->id?>" class="accordion-collapse collapse" aria-labelledby="heading-<?php echo $cat->id?>" data-bs-parent="#categoriesAccordion">
                                        <div class="accordion-body">
                                            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-1">
                                                <tbody>
                                                    <?php renderCategoryRows($getcat->data, $cat->id)?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                    } else {
                        ?>
                        <div class="text-center"><strong>No category added..</strong></div>
                        <?php
                    }
                    ?>
                </div>
                <!--end::Accordion container-->

            </div>
            <!--begin::Body-->
        </div>
        <!--end::Tables Widget 10-->
    </div>
</div>