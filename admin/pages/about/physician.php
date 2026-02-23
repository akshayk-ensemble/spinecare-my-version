<?php 
$v1 = isset($_GET['v2'])?$site->str2url($_GET['v2']):'meet-the-doctor';
$file = 'physician/'.$v1.'.php';
if(file_exists($site->admindir.'about/'.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>