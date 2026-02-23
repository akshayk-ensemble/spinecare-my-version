<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$page = $db->get('pages', array('id'=>$id));
if($id!='new' && $page==false){
    $site->redirect($site->adminurl.'service/condition/');
}
$is_new = $id =='new';
$condition = $db->get('service_condition', array('pageid'=>$id));

if(isset($_POST['heading'], $_POST['catid'], $_POST['video_title'], $_POST['video'], $_POST['description'], $_POST['title'], $_POST['metadesc'], $_POST['keywords'] , $_POST['canonical'])){

    $heading    = $site->esc($_POST['heading']);
    $catid      = intval($_POST['catid']);
    $vi_tit     = $site->esc($_POST['video_title']);
    $video      = $site->esc($_POST['video']);
    $desc       = $site->esc($_POST['description']);
    $template   = 'conditions-we-treat';

    $title = $site->esc($_POST['title']);
    $metadesc = $site->esc($_POST['metadesc']);
    $keywords = $site->esc($_POST['keywords']);
    $canonical = $site->esc($_POST['canonical']);
    $site->msg('Error ocuured.');

    if($heading!=''){
        $data = array('heading'=>$heading, 'template'=>$template, 'type'=>'condition', 'title'=>$title,'metades'=>$metadesc, 'keywords'=>$keywords, 'canonical'=>$canonical);
        $surData = array('catid'=>$catid, 'video_title'=>$vi_tit, 'description'=>$desc, 'video'=>$video);

        if($is_new){
            $slug = $db->new_slug('pages','slug', $heading);
            $data['slug'] = $slug;
            $id = $db->insert('pages', $data);
            $surData['pageid'] = $id;
            $db->insert('service_condition', $surData);
            $site->msg('Conditions we treat successfully added.', 'success');
        }else{
            $slug = $site->esc($_POST['slug']);
            $slug = $db->new_slug('pages','slug', $slug, $id);
            $data['slug'] = $slug;
            $db->update('pages',array('id'=>$id), $data);
            $db->update('service_condition',array('pageid'=>$id), $surData);
            $site->msg('Conditions we treat successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'service/condition/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Conditions we treat</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="service/condition/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Condition</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="service/condition/"><i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label class="form-label required">Title</label>
                        <input  placeholder="Title" name="heading"  class="form-control" type="text" data-type="string" value="<?php echo $page!=false?$page->heading:''?>">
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
                                <label class="form-label">Video URL</label>
                                <input  placeholder="Video URL" name="video" class="form-control" type="text" value="<?php echo $condition!=false?$condition->video:''?>">
                            </div>
                        </div>
                        <!--<div class="col-md-2">
                            <div class="mb-4">
                                <label class="form-label">Order</label>
                                <input  placeholder="Order" name="order" class="form-control" type="text" value="<?php //echo $condition!=false?$condition->srt:''?>">
                            </div>
                        </div>-->
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label class="form-label">Video Title</label>
                                <input  placeholder="Video Title" name="video_title" class="form-control" type="text" value="<?php echo $condition!=false?$condition->video_title:''?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label class="form-label required">Category</label>
                                <select name="catid" data-control="select2" data-hide-search="false" class="form-select" data-placeholder="Choose category" data-type="string" data-label="Category">
                                    <option value=""></option>
                                    <?php
                                    $categories = $db->get('service_condition_category', array('#all'=>1, '#srt'=>'srt asc'), 'title, id');
                                    if(!empty($categories->data)){
                                        foreach($categories->data as $cat){
                                            ?>
                                            <option value="<?php echo $cat->id?>" <?php echo $condition!=false&&$condition->catid==$cat->id?'selected':''?>><?php echo $cat->title?></option>
                                            <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-lg-12">
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="editorsmall" name="description"><?php echo $condition!=false?$condition->description:''?></textarea>
                    </div>
                </div>
            </div>
            <div class="separator separator-dashed my-5"></div>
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
            <div class="card-footer text-center">
                <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
            </div>
        </div>
    </div>
</form>

<?php 
$account->addfooterjs('service', array($assetUrl.'plugins/global/tinymce/tinymce.min.js'));
?> 