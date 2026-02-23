<?php 
if(isset($_GET['delete'])){
	$site->msg();
	$id= $site->esc($_GET['delete']);
	if(intval($id)>0){
		$db->delete('seo', array('id'=>$id));	
		$site->msg('SEO is successfully deleted.', 'success');
	}
	$site->redirect();
}
?>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="card card-custom">
    <div class="card-header flex-wrap py-5">
        <div class="card-title">
            <h3 class="card-label">SEO URLS
        </div>
        <div>
            <a href="pages/seo/new/" class="btn btn-primary font-weight-bold"> <i class="la la-plus"></i> Add New</a>
        </div>
    </div>
    <div class="card-body">
        <!--begin: Datatable-->
        <table class="table table-separate table-head-custom table-checkable" id="kt_datatable">
            <thead>
                <tr>
                	<th>#</th>
					<th>URL</th>
					<th>Seo title</th>
					<th>Seo description</th>
					<th>Seo keywords</th>
					<th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $getpage = $db->get('seo', array('#all'=>1));
				foreach($getpage->data as $page){
                ?>
                <tr>
					<td><?php echo $page->id?></td>
					<td>
						<?php echo $page->url?>	
					</td>
					<td><?php echo $page->metatitle==''?'-':$page->metatitle?></td>
					<td><?php echo $page->metades==''?'-':$site->more($page->metades)?></td>
					<td><?php echo $page->keywords==''?'-':$page->keywords?></td>
					<td>
						<a href="pages/seo/<?php echo $page->id?>/" class="label label-inline" title="Edit details">
                            <i class="la la-edit"></i> Edit
                        </a> 
					</td>
				</tr>
                <?php 
                }
                ?> 
            </tbody>
        </table>
        <!--end: Datatable-->
    </div>                            
</div>
<?php 
$account->addfooterjs('pages', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>	
