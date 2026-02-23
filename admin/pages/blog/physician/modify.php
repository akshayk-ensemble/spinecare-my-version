<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$page = $db->get('pages', array('id'=>$id));
if($id!='new' && $page==false){
    $site->redirect($site->adminurl.'blog/physician/');
}
$is_new = $id =='new';
$blog = $db->get('blog', array('pageid'=>$id));

$getBlogCat = $db->get('blogaddcate', array('pageid'=>$id, '#all'=>1));
$blogCat = array();
foreach($getBlogCat->data as $bcat){
    $blogCat[$bcat->catid] = $bcat->catid;
}

if(isset($_POST['heading'], $_POST['description'], $_POST['title'], $_POST['metadesc'], $_POST['keywords'] , $_POST['canonical'])){

    $heading = $site->esc($_POST['heading']);
    $desc = $site->esc($_POST['description']);
    $template = 'blog-detail';

    $title = $site->esc($_POST['title']);
    $metadesc = $site->esc($_POST['metadesc']);
    $keywords = $site->esc($_POST['keywords']);
    $canonical = $site->esc($_POST['canonical']);
    $site->msg('Error ocuured.');

    if($heading!='' && $desc!=''){
        $data = array('heading'=>$heading, 'template'=>$template, 'type'=>'blog', 'title'=>$title, 'metades'=>$metadesc, 'keywords'=>$keywords, 'canonical'=>$canonical);
        $blogdata = array('description'=>$desc, 'type'=>'physician');

        if($_FILES['image']){
            $file = $_FILES['image'];
            $thumb = array(
                array('width'=>305, 'height'=>127),
            );
            if($file['name']!=''){
                $newimg = $site->create_thump($file, 'blogs', 'random', $thumb);
                $blogdata['image'] = $newimg;
                !$is_new?$site->remove_file('uploads/blogs/'.$blog->image):'';
                !$is_new?$site->remove_file('uploads/blogs/'.$site->get_file_variation($blog->image, '305x127')):'';
            }
        }

        if($is_new){
            $slug = $db->new_slug('pages','slug', $heading );
            $data['slug'] = $slug;
            $id = $db->insert('pages', $data);
            $blogdata['pageid'] = $id;
            $blogdata['date'] = $datetime;
            $db->insert('blog', $blogdata);
            $site->msg('Physician Blog successfully added.', 'success');
        }else{
            $slug = $site->esc($_POST['slug']);
            $slug = $db->new_slug('pages','slug', $slug, $id);
            $data['slug'] = $slug;
            $db->update('pages',array('id'=>$id), $data);
            $db->update('blog',array('pageid'=>$id), $blogdata);
            $site->msg('Physician Blog successfully updated.', 'success');
        }

        if(isset($_POST['category']) && !empty($_POST['category'])){
            $categry = $_POST['category'];
            $res1 = array_diff($categry, $blogCat);
            foreach($res1 as $res){
                $db->insert('blogaddcate', array('pageid'=>$id, 'catid'=>$res));
            }
            $res2 = array_diff($blogCat, $categry);
            foreach($res2 as $res){
                $db->delete('blogaddcate', array('pageid'=>$id, 'catid'=>$res));
            }
        }else{
            $db->delete('blogaddcate', array('pageid'=>$id));
        }
    }
    $site->redirect($site->adminurl.'blog/physician/modify/'.$id.'/');
}
?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header"> 
            <div class="card-title"><?php echo $is_new?'Add ':'Edit '?>Physician Blog</div>
            <div class="card-toolbar">
                <?php 
                echo '<a href="blog/physician/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                if(!$is_new){
                    echo '<a href="blog/physician/modify/new/" class="text-right btn btn-sm btn-primary font-weight-bold"> <i class="la la-plus"> </i> Add New Blog</a>';
                }
                ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="form-label required">Title</label>
                                <input  placeholder="Title" name="heading"  class="form-control" type="text" data-type="string" data-label="Title" value="<?php echo $page!=false?$page->heading:''?>">
                            </div>
                        </div>
                        <?php
                        if(!$is_new){
                            ?>
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label class="form-label">Slug</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><?php echo $site->domain; ?></span></div>
                                        <input type="text" class="form-control"  placeholder="Slug" name="slug" data-type="string" value="<?php echo $page!=false?$page->slug:''?>" />
                                    </div>
                                </div>
                            </div>
                            <?php 
                        }
                        ?>
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="form-label required">Image</label>
                                <input type="file" name="image" class="form-control" <?php echo $blog!=false && $blog->image!=''?'':'data-type="string"'?> data-label="Image" accept="image/*">
                                <small>*Image Size 1165px X 485px</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php 
                    if($blog!=false && $blog->image!=''){
                        ?>
                        <div class="mb-4 p-5">
                            <img src="../uploads/blogs/<?php echo $blog->image?>" width="150">
                            <br/> <br/>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label mb-5 required">Category</label>
                        <div id="categrySec">
                            <?php 
                            $getCat = $db->get('blogcategories', array('#all'=>1));
                            foreach($getCat->data as $cat){
                                ?>
                                <div class="form-check form-check-inline mb-4">
                                    <label class="form-check-label"><?php echo $cat->category?>
                                        <input class="form-check-input" type="checkbox" name="category[]" <?php echo isset($blogCat[$cat->id])?'checked':''?> value="<?php echo $cat->id?>">
                                    </label>
                                </div>
                                <?php 
                            }
                            ?>
                        </div>
                        <input type="hidden" name="" data-type="func" data-errormsg="Invalid Category" data-func="chooseCategory">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-4">
                        <label class="form-label">Blog Content</label>
                        <textarea class="editorsmall" name="description"><?php echo $blog!=false?$blog->description:''?></textarea>
                    </div>
                </div>
            </div>
            <hr/>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card-title mb-5"><h4>SEO</h4></div>
                    <div class="mb-4">
                        <label class="form-label">SEO Title</label>
                        <input  placeholder="SEO Title" name="title"  class="form-control" type="text"  value="<?php echo $page!=false?$page->title:''?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" placeholder="Meta Description" name="metadesc"><?php echo $page!=false?$page->metades:''?></textarea> 
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Keywords</label>
                        <textarea class="form-control" placeholder="Keywords" name="keywords"><?php echo $page!=false?$page->keywords:''?></textarea> 
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Canonical</label>
                        <textarea  placeholder="Canonical" name="canonical" class="form-control"><?php echo $page!=false?$page->canonical:''?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-sm btn-primary me-2">Submit</button>
        </div>
    </div>
</form>  

<?php 
$account->addfooterjs('blog', array($assetUrl.'plugins/global/tinymce/tinymce.min.js', $assetUrl.'pagejs/blog.js'));
?>  