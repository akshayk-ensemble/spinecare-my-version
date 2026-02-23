<?php 
$v1 = isset($_GET['v2'])?$site->str2url($_GET['v2']):'list';
$file = 'category/'.$v1.'.php';
if(file_exists($site->admindir.'practice/'.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>