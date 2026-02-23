<?php 
$v1 = isset($_GET['v3'])?$site->str2url($_GET['v3']):'list';
$file = 'category/'.$v1.'.php';
if(file_exists($site->admindir.'service/condition/'.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>