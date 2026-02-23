<?php 
$v1 = isset($_GET['v2'])?$site->str2url($_GET['v2']):'list';
$file = 'physician/'.$v1.'.php';
if(file_exists($site->admindir.'testimonial/'.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>