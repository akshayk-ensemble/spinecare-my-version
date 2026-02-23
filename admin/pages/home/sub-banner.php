<?php 
$v1 = isset($_GET['v2'])?$site->str2url($_GET['v2']):'list';
$file = 'sub-banner/'.$v1.'.php';
if(file_exists($site->admindir.'home/'.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>