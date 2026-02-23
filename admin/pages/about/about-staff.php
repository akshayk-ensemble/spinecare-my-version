<?php 
$v1 = isset($_GET['v2'])?$site->str2url($_GET['v2']):'staff-list';
$file = 'about-staff/'.$v1.'.php';
if(file_exists($site->admindir.'about/'.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>