<?php
$rtn = new stdClass;
$rtn->image = '';
if(isset($_GET['id'], $_FILES['file'])){
	$file = $_FILES['file'];
	$id = $site->esc($_GET['id']);
	if($file['name']!='' && $id!=''){
		// $thumb = array(
        //     array('width'=>'700', 'height'=>'438'),
        // );
		$newimg = $site->upload_img($file, 'gallery-images', 'random', 1200, 800, true);
		$rtn->image  =  $newimg;
		if($newimg!=''){
			$db->insert('media_gallery_images', array('pageid'=>$id, 'image'=>$newimg));
		}
	}
}elseif(isset($_POST['type'], $_POST['id'])){
	$id = $site->esc($_POST['id']);
	$getimg = $db->get('media_gallery_images', array('id'=>$id), 'image');
	if($getimg!=false){
		$site->remove_file('uploads/media/'.$getimg->image);
		//$site->remove_file('uploads/services/'.$site->get_file_variation($getimg->image, '700x438'));
		$db->delete('media_gallery_images', array('id'=>$id));
		$rtn->image = true;
	}
}
header('Content-type: application/json');
echo json_encode($rtn);
?>