<?php 
$response = new stdClass();
$response->status 	= "error";
if(isset($_GET["uname"], $_GET["id"])){
	$uname = $site->esc($_GET["uname"]);
	$id = $site->esc($_GET["id"]);
	$is_new = $id =='new';
	if($uname!=''){
		 $exist = $is_new?$db->get('admin', array('username'=>$uname), 'id'):$db->get('admin', array('username'=>$uname, '#cus'=>'id!='.$id), 'id');
		if($exist!=false){
            $response->msg      = '<span class="text-danger">Username already taken</span>';
			$response->status   = 'exist';
		}else{
            $response->msg      = '<span class="text-success">Username available</span>';
			$response->status   = 'ok';
		}
	}
}
$site->json($response);
?>