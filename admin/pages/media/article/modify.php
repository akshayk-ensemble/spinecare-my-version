<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$page = $db->get('pages', array('id'=>$id));
if($id!='new' && $page==false){
    $site->redirect($site->adminurl.'media/article/');
}
$is_new = $id =='new';
$article = $db->get('media', array('pageid'=>$id));

if(isset($_POST['heading'], $_POST['title'], $_POST['metadesc'], $_POST['keywords'] , $_POST['canonical'])){

    $heading    = $site->esc($_POST['heading']);
    $desc       = $site->esc($_POST['description']);
    $priority   = isset($_POST['priority'])?1:0;
    //$order      = $site->esc($_POST['order']);
    //$order      = $order!=''?$order:NULL;

    $title      = $site->esc($_POST['title']);
    $metadesc   = $site->esc($_POST['metadesc']);
    $keywords   = $site->esc($_POST['keywords']);
    $canonical  = $site->esc($_POST['canonical']);
    $site->msg('Error ocuured.');

    if($heading!=''){
        $data = array('heading'=>$heading, 'template'=>'event-detail', 'type'=>'media', 'title'=>$title, 'metades'=>$metadesc, 'keywords'=>$keywords, 'canonical'=>$canonical);
        $artdata = array('description'=>$desc, 'priority'=>$priority, 'type'=>'article');

        if($_FILES['image']){
            $file = $_FILES['image'];
            $thumb = array(
                array('width'=>400, 'height'=>267),
            );
            if($file['name']!=''){
                $newimg = $site->create_thump($file, 'media', 'random', $thumb);
                $artdata['image'] = $newimg;
                $newimg?$site->remove_file('uploads/media/'.$article->image):'';
                $newimg?$site->remove_file('uploads/media/'.$site->get_file_variation($article->image, '400x267')):'';
            }
        }

        if($is_new){
            $slug = $db->new_slug('pages', 'slug', $heading );
            $data['slug'] = $slug;
            $id = $db->insert('pages', $data);
            $artdata['pageid'] = $id;
            $artdata['created_at'] = $datetime;
            $db->insert('media', $artdata);
            $site->msg('Article successfully added.', 'success');
        }else{
            $slug = $site->esc($_POST['slug']);
            $slug = $db->new_slug('pages','slug', $slug, $id);
            $data['slug'] = $slug;
            $db->update('pages',array('id'=>$id), $data);
            $db->update('media',array('pageid'=>$id), $artdata);
            $site->msg('Article successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'media/article/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Article</div>
                    <div class="card-toolbar">
                        <?php
                        if(!$is_new){
                            ?>
                            <a class="btn btn-sm btn-primary me-3" href="media/article/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Article</a>
                            <?php
                        }
                        ?>
                        <a class="btn btn-sm btn-success" href="media/article/">  <i class="fas fa-backward"></i> Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-4">
                                <label class="form-label required">Title</label>
                                <input  placeholder="Title" name="heading"  class="form-control" type="text" data-type="string" data-label="Title" value="<?php echo $page!=false?$page->heading:''?>">
                            </div>
                            <?php
                            if(!$is_new){
                                ?>
                                <div class="mb-4">
                                    <label class="form-label">Slug</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><?php echo $site->domain; ?></span></div>
                                        <input type="text" class="form-control"  placeholder="Slug" name="slug" data-type="string" value="<?php echo $page!=false?$page->slug:''?>" />
                                    </div>
                                </div>
                                <?php 
                            }
                            ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label class="form-label required">Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*" <?php echo $page==false?'data-type="string"':''?> data-label="Image">
                                        <small>*Image Size 1200px X 800px</small>
                                    </div>
                                </div>
                                <!--<div class="col-md-3">
                                    <div class="mb-4">
                                        <label class="form-label">Order</label>
                                        <input type="number" name="order" class="form-control" value="<?php //echo $article!=false?$article->srt:''?>">
                                    </div>
                                </div>-->
                            </div>
                            <div class="mt-4 mb-4">
                                <div class="form-check form-check-inline mb-4">
                                    <label class="form-check-label">
                                        Highlight
                                        <input class="form-check-input" type="checkbox" name="priority" <?php echo $article!=false && $article->priority==1?'checked':''?>>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <?php 
                            if($article!=false && $article->image!=''){
                                ?>
                                <div class="mt-8 ms-5">
                                    <img src="../uploads/media/<?php echo $article->image?>" width="280">
                                    <br/> <br/>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="form-label">Description</label>
                                <textarea class="editorsmall" name="description"><?php echo $article!=false?$article->description:''?></textarea>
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
                    <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form> 
<?php 
$account->addfooterjs('media', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?>