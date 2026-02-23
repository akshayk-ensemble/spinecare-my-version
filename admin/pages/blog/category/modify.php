<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$cate = $db->get('blogcategories', array('id'=>$id));
if($id!='new' && $cate==false){
    $site->redirect($site->adminurl.'blog/category/');
}
$is_new = $id =='new';
if(isset($_POST['category'])){
    $category = $site->esc($_POST['category']);
    if($category!=''){
        $data = array('category'=>$category);
        if($is_new){
            $slug = $db->new_slug('blogcategories','slug', $category );
            $data['slug'] = $slug;
            $id = $db->insert('blogcategories', $data);
            $site->msg('Category successfully added.', 'success');
        }else{
            $slug = $db->new_slug('blogcategories','slug', $category, $id);
            $data['slug'] = $slug;
            $db->update('blogcategories',array('id'=>$id), $data);
            $site->msg('Category successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'blog/category/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Category</h3>
                    </div>
                    <div class="mt-5">
                        <?php 
                        echo '<a href="blog/category/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                        if(!$is_new){
                            echo '<a href="blog/category/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"></i> Add New</a>';
                        }
                        ?>
                    </div>
                    
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <input class="form-control"  type="text" name="category" data-type="string" value="<?php echo $cate!=false?$cate->category:''?>">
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