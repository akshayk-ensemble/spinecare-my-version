<?php 
if(!$admin->have_access('site-options', $logged_user)){
    $site->redirect($site->adminurl.'dashboard/');
}
$v1 = isset($_GET['v1'])?$site->str2url($_GET['v1']):'general';
$file = 'options/'.$v1.'.php';
if(file_exists($site->admindir.$file)){
    ## saving data for all the forms
    if(isset($_POST['subOption'], $_POST['option'])){
        $option = $_POST['option'];
        if(!empty($option)){
            if(isset($_FILES)){
                $files  = $_FILES;
                $allow  = array("jpg", "jpeg", "png", "gif", "wmp", "pdf", "doc", "docx", "xl", "csv", "txt", "flv");
                $folder = 'general';
                foreach($files as $key=>$f){
                   if($key=='robots'){
                        $allow = array('txt');
                        $folder ='';
                   }elseif($key=='sitemap'){
                        $allow = array('xml');
                        $folder='';
                   }
                   $resp = $site->upload_file($f, $folder, $key, $allow);
                   $resp?$option[$key]= $resp:'';
                }
            }
            foreach($option as $key=>$val){
                $getopt = $db->get('options', array('key'=>$key, 'type'=>$v1), 'id');
                if($getopt==false){
                    $db->insert('options',array('key'=>$key, 'value'=>$val, 'type'=>$v1));
                }else{
                    $db->update('options',array('key'=>$key, 'type'=>$v1), array('value'=>$val));
                }
                if($key=='addno'){
                    $db->update('add_number', array('id'=>1), array('current'=>$val));
                    $db->update('add_number', array('id'=>1), array('start'=>$val));
                }
            }
            $site->msg('Options changed.', 'success');   
        }
        $site->redirect();
    }
    ## fetching data for all the forms 
    $getopt = $db->get('options', array('type'=>$v1, '#all'=>1));
    $optarray = array();
    foreach($getopt->data as $opt){
        $optarray[$opt->key] = $opt->value;
    }
    ## including file
    include($file);
}else{
    $site->redirect($site->adminurl.'404/');
}
?>