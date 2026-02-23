<?php 
$id = isset($_GET['v2'])?$_GET['v2']:'new';
$seo = $db->get('seo', array('id'=>$id));
if($id!='new' && $seo==false){
    $site->redirect($site->adminurl.'pages/urllists/');
}
$is_new = $id =='new';
if(isset($_POST['url'], $_POST['metatitle'], $_POST['metades'], $_POST['keywords'], $_POST['canonical'])){
    $url = $site->esc($_POST['url']);
    $metatitle = $site->esc($_POST['metatitle']);
    $metadesc = $site->esc($_POST['metades']);
    $keywords = $site->esc($_POST['keywords']);
    $canonical = $site->esc($_POST['canonical']);
    $site->msg('Error ocuured.');
    if($url!='' && $metatitle!=''){
        $data = array('url'=>$url, 'metatitle'=>$metatitle,'metades'=>$metadesc, 'keywords'=>$keywords, 'canonical'=>$canonical);
        if($is_new){
            $id = $db->insert('seo', $data);
            $site->msg('seo successfully added.', 'success');
        }else{
            $db->update('seo',array('id'=>$id), $data);
            $site->msg('seo successfully updated.', 'success');
        }
        
    }
    $site->redirect($site->adminurl.'pages/seo/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">SEO</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                                <label>URL</label>
                                <div class="input-group mb-15"> <span class="input-group-addon mt-2"><?php echo $site->domain; ?></span>
                                    <input  placeholder="URL" name="url"  class="form-control" type="text"  value="<?php echo $seo!=false?$seo->url:''?>">
                                </div>
                                <small>Eg: recipe/ice-cream/</small>
                            </div>
                            <div class="form-group">
                                <label>SEO Title</label>
                                <input  placeholder="SEO Title" name="metatitle"  class="form-control" type="text"  value="<?php echo $seo!=false?$seo->metatitle:''?>">
                            </div>
                            <div class="form-group">
                                <label>Meta Description</label>
                                <textarea class="form-control" placeholder="Meta Description" name="metades"><?php echo $seo!=false?$seo->metades:''?></textarea> 
                            </div>
                            <div class="form-group">
                                <label>Keywords</label>
                                <textarea class="form-control" placeholder="Keywords" name="keywords"><?php echo $seo!=false?$seo->keywords:''?></textarea> 
                            </div>
                            <div class="form-group">
                                <label >Canonical</label>
                                <textarea  placeholder="Canonical" name="canonical" class="input-sm form-control-sm form-control"><?php echo $seo!=false?$seo->canonical:''?></textarea>
                            </div>
                        </div>
                    </div> 
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary mr-2">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>
<?php 
$account->addfooterjs('seo', array($assetUrl.'js/pages/crud/forms/widgets/select2.js', $assetUrl.'plugins/global/tinymce/tinymce.min.js?ver=1.001'));
?>  