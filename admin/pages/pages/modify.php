<?php 
$id = isset($_GET['v2'])?$_GET['v2']:'new';
$page = $db->get('pages', array('id'=>$id));
if($id!='new' && $page==false){
	$site->redirect($site->adminurl.'pages/');
}
$is_new = $id =='new';
if(isset($_POST['heading'],  $_POST['title'], $_POST['metadesc'], $_POST['keywords'], $_POST['canonical'])){
	$heading = $site->esc($_POST['heading']);
	$title = $site->esc($_POST['title']);
	$metadesc = $site->esc($_POST['metadesc']);
	$keywords = $site->esc($_POST['keywords']);
	$canonical = $site->esc($_POST['canonical']);
	$site->msg('Error ocuured.');
	if($heading!=''){
		$data = array('heading'=>$heading,  'title'=>$title,'metades'=>$metadesc, 'keywords'=>$keywords, 'canonical'=>$canonical);
		if($is_new){
			//$slug = $db->new_slug('pages','slug', $heading );
			//$data['slug'] = $slug;
			$id = $db->insert('pages', $data);
			$site->msg('Page successfully added.', 'success');
		}else{
			//$slug = $site->esc($_POST['slug']);
			//$slug = $db->new_slug('pages','slug', $slug, $id);
			//$data['slug'] = $slug;
			$db->update('pages',array('id'=>$id), $data);
			$site->msg('Page successfully updated.', 'success');
		}
	}
	$site->redirect($site->adminurl.'pages/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
	<div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title"> SEO</div>
            <div class="card-toolbar">
                <a class="btn btn-sm btn-success me-4" href="pages/">  <i class="fas fa-backward"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">
					<div class="mb-4">
						<label class="form-label">Heading</label>
						<input  placeholder="Heading" name="heading"  class="form-control" type="text" data-type="string" value="<?php echo $page!=false?$page->heading:''?>">
					</div>
					<?php
					if(!$is_new){
						?>
						<div class="mb-4">
							<label class="form-label">Slug</label>
							<div class="input-group mb-5">
								<span class="input-group-text"><?php echo $site->domain?></span>
								<input  placeholder="Slug" name="slug" class="form-control" readonly="readonly" type="text" data-type="string" value="<?php echo $page!=false?$page->slug:''?>">
							</div>
						</div>
						<?php 
					}
					?>
					<div class="mb-4">
						<label class="form-label">SEO Title</label>
						<input  placeholder="SEO Title" name="title" class="input-sm form-control-sm form-control" type="text" value="<?php echo $page!=false?$page->title:''?>">
					</div>
					<div class="mb-4">
						<label class="form-label">Meta Description</label>
						<textarea  placeholder="Meta Description" name="metadesc" class="input-sm form-control-sm form-control" ><?php echo $page!=false?$page->metades:''?></textarea>
					</div>
					<div class="mb-4">
						<label class="form-label">Keywords</label>
						<textarea  placeholder="Keywords" name="keywords" class="input-sm form-control-sm form-control"><?php echo $page!=false?$page->keywords:''?></textarea>
					</div>
					<div class="mb-4">
						<label class="form-label">Canonical</label>
						<textarea  placeholder="Canonical" name="canonical" class="input-sm form-control-sm form-control"><?php echo $page!=false?$page->canonical:''?></textarea>
					</div>
                </div>
            </div>
        </div>
		<div class="card-footer">
			<button class="btn btn-sm btn-primary mr-2">Submit</button>
		</div>
    </div>
</form>
