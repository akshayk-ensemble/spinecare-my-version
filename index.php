<?php 
require_once("application/functions.php");
if($route->type=='admin'){
	$file = $route->file=='login'?'login':'template';
	require_once('admin/'.$file.'.php');
}elseif($route->type=='ajax' && $route->page!='' && $route->file!=''){
	require_once('ajax-files/'.$route->page.'/'.$route->file.'.php');
}elseif($route->page=='404'){
	http_response_code(404);
	require_once('site/template.php');
	die();
}else{
	$mainTenance = $db->options(array("maintenance"));
	if(isset($mainTenance->maintenance)  && $mainTenance->maintenance==1){
		require_once('site/maintenance.php');
	}else{
		require_once('site/template.php');
	}
}
?>

