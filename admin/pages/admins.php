<?php 
if($admin->have_access('admins', $logged_user)){
	$v1 = isset($_GET['v1'])?$site->str2url($_GET['v1']):'list';
	$file = 'admins/'.$v1.'.php';
	if(file_exists($site->admindir.$file)){
	    include($file);
	}else{
	    $site->redirect($site->adminurl.'404/');
	}
}else{
	$site->redirect($site->adminurl.'dashboard/');
}
?>