<?php 
$v1 = isset($_GET['v1'])?$site->str2url($_GET['v1']):'form';
$file = 'practice/'.$v1.'.php';
if(file_exists($site->admindir.$file)){
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>