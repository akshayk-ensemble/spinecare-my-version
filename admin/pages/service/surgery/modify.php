<?php 
$id = isset($_GET['v3'])?$_GET['v3']:'new';
$page = $db->get('pages', array('id'=>$id));
if($id!='new' && $page==false){
    $site->redirect($site->adminurl.'service/surgery/');
}
$is_new = $id =='new';
$surgery = $db->get('about_surgeries', array('pageid'=>$id));

if(isset($_POST['heading'], $_POST['shortdesc'], $_POST['video'], $_POST['description'], $_POST['title'], $_POST['metadesc'], $_POST['keywords'] , $_POST['canonical'])){

    $heading    = $site->esc($_POST['heading']);
    $shortdesc  = $site->esc($_POST['shortdesc']);
    //$order      = $site->esc($_POST['order']);
    //$order      = $order!=''?$order:NULL;
    $video      = $site->esc($_POST['video']);
    $desc       = $site->esc($_POST['description']);
    $template   = 'surgeries-we-do';

    $title = $site->esc($_POST['title']);
    $metadesc = $site->esc($_POST['metadesc']);
    $keywords = $site->esc($_POST['keywords']);
    $canonical = $site->esc($_POST['canonical']);
    $site->msg('Error ocuured.');

    if($heading!=''){
        $data = array('heading'=>$heading, 'template'=>$template, 'type'=>'service', 'title'=>$title,'metades'=>$metadesc, 'keywords'=>$keywords, 'canonical'=>$canonical);
        $surData = array('shortdes'=>$shortdesc, 'description'=>$desc, 'video'=>$video);

        if($is_new){
            $slug = $db->new_slug('pages','slug', $heading);
            $data['slug'] = $slug;
            $id = $db->insert('pages', $data);
            $surData['pageid'] = $id;
            $db->insert('about_surgeries', $surData);
            $site->msg('Surgeries we do successfully added.', 'success');
        }else{
            $slug = $site->esc($_POST['slug']);
            $slug = $db->new_slug('pages','slug', $slug, $id);
            $data['slug'] = $slug;
            $db->update('pages',array('id'=>$id), $data);
            $db->update('about_surgeries',array('pageid'=>$id), $surData);
            $site->msg('Surgeries we do successfully updated.', 'success');
        }
    }
    $site->redirect($site->adminurl.'service/surgery/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"><?php echo $is_new?'Add':'Edit'?> Surgeries we do</div>
            <div class="card-toolbar">
                <?php
                if(!$is_new){
                    ?>
                    <a class="btn btn-sm btn-primary me-3" href="service/surgery/modify/new/"><i class="ki-duotone ki-plus fs-2"></i>Add New Surgery</a>
                    <?php
                }
                ?>
                <a class="btn btn-sm btn-success" href="service/surgery/"><i class="fas fa-backward"></i> Back</a>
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
                                <input  placeholder="Video URL" name="video" class="form-control" type="text" value="<?php echo $surgery!=false?$surgery->video:''?>">
                            </div>
                        </div>
                        <!--<div class="col-md-2">
                            <div class="mb-4">
                                <label class="form-label">Order</label>
                                <input  placeholder="Order" name="order" class="form-control" type="text" value="<?php //echo $surgery!=false?$surgery->srt:''?>">
                            </div>
                        </div>-->
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-lg-12">
                    <div class="mb-4">
                        <label class="form-label">Short Description</label>
                        <textarea class="editorsmall" name="shortdesc"><?php echo $surgery!=false?$surgery->shortdes:''?></textarea>
                    </div>
                </div>
                <div class="separator separator-dashed my-5"></div>
                <div class="col-lg-12">
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="editorsmall" name="description"><?php echo $surgery!=false?$surgery->description:''?></textarea>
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