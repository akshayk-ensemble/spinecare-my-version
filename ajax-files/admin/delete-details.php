<?php
$rtn = 0;
if(isset($_POST['id'], $_POST['table']) && $logged_user){
	$id 	= intval($_POST['id']);
	$table 	= $site->esc($_POST['table']);
	if($id!='' && $table!=''){
		$getTbl = $db->get($table, array('id'=>$id));
		if($getTbl){
			$db->delete($table, array('id'=>$id));
			$rtn = 1;
		}
	}
}
echo $rtn;
?>