<?php 
require_once("application/functions.php");
#### Delete Session files
if ($handle = opendir($session_path)) {
    while (false !== ($file = readdir($handle))) { 
        $filelastmodified = filemtime($session_path .'/'. $file);
        //24 hours in a day * 3600 seconds per hour
        if((time() - $filelastmodified) > 24*3600 && is_file($session_path .'/'. $file)){
           unlink($session_path .'/'. $file);
        }
    }
    closedir($handle); 
}
$site->write_file($site->basedir."cron-done.html", '<br/>--------------------------------------------- '.date('d-m-Y h:i A').' ------------------------------------------------------------------<br/>');
echo 'Deny from all';
?>

