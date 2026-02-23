<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$category = $db->get('practice_form_categories', array('id'=>$id));
if($id!='new' && $category==false){
    $site->redirect($site->adminurl.'practice/category/');
}
$is_new = $id =='new';

if(isset($_POST['title'], $_POST['order'])){
    $title  = $site->esc($_POST['title']);
    $order  = $site->esc($_POST['order']);
    $order  = $order!=''?$order:NULL;
    $parent = isset($_POST['parent'])?intval($_POST['parent']):NULL;

    if($title!=''){
        $data = array('title'=>$title, 'srt'=>$order, 'parentid'=>$parent);

        if($is_new){
            $slug = $db->new_slug('practice_form_categories','slug', $title );
            $data['slug'] = $slug;
            $id = $db->insert('practice_form_categories', $data);
            $site->msg('Category successfully added.', 'success');
        }else{
            $slug = $db->new_slug('practice_form_categories','slug', $title, $id);
            $data['slug'] = $slug;
            $db->update('practice_form_categories',array('id'=>$id), $data);
            $site->msg('Category successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'practice/category/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label"><?php echo $is_new?'Add ':'Edit '?>Category</h3>
                    </div>
                    <div class="mt-5">
                        <?php 
                        echo '<a href="practice/category/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                        if(!$is_new){
                            echo '<a href="practice/category/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"></i> Add New Category</a>';
                        }
                        ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-10 mb-4">
                            <div class="form-group">
                                <label class="form-label required">Title</label>
                                <input class="form-control" type="text" name="title" data-type="string" data-label="Title" value="<?php echo $category!=false?$category->title:''?>">
                            </div>
                        </div>
                        <div class="col-lg-2 mb-4">
                            <div class="form-group">
                                <label class="form-label">Order</label>
                                <input class="form-control" type="number" name="order" value="<?php echo $category!=false?$category->srt:''?>">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="form-label">Parent Category</label>
                                <select name="parent" data-control="select2" data-hide-search="false" class="form-select" data-placeholder="Choose Parent Category">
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
                                        renderCategoryOptions($categories->data, null, 0, $category!=false? $category->parentid:false);
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-sm btn-primary mr-2">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>