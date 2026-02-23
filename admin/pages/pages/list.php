<?php 
if(isset($_GET['delete'])){
	$site->msg();
	$id= $site->esc($_GET['delete']);
	if(intval($id)>0){
		$db->delete('pages', array('id'=>$id));	
		$site->msg('Page is successfully deleted.', 'success');
	}
	$site->redirect();
}
?>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="<?php echo $assetUrl?>plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="card shadow-sm">
    <div class="card-header">
        <div class="card-title">Pages</div>
    </div>
    <div class="card-body">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="simple_datatable">
                <thead>
                    <tr class="fw-bold text-dark fs-6 fw-bolder">
                        <th>#</th>
                        <th>Heading</th>
                        <th>Seo title</th>
                        <th>Seo description</th>
                        <th>Seo keywords</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $getpage = $db->get('pages', array('#all'=>1, '#cus'=>' type in("file", "login")'));
                    foreach($getpage->data as $page){
                    ?>
                    <tr>
                        <td><?php echo $page->id?></td>
                        <td>
                            <?php echo $page->heading?>	
                        </td>
                        <td><?php echo $page->title==''?'-':$page->title?></td>
                        <td><?php echo $page->metades==''?'-':$site->more($page->metades)?></td>
                        <td><?php echo $page->keywords==''?'-':$page->keywords?></td>
                        <td>
                            <a href="pages/modify/<?php echo $page->id?>/" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Page">
                                <i class="ki-duotone ki-pencil fs-3 text-primary">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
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
</div>
<?php
$account->addfooterjs('pages', array($assetUrl.'plugins/custom/datatables/datatables.bundle.js'));
?>	
