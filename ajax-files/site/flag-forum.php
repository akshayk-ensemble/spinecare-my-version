<?php
$response = new stdClass();
$response->status = "error";

if(isset($_POST['id'])){
	$id = intval($_POST['id']);

    if($id!=''){
        $prevFlag = $db->get('forum', array('id'=>$id), 'flagged');
        if($prevFlag!=false){
            $changeFlag = $prevFlag->flagged==1?0:1;
            $updateResult = $db->update('forum', array('id'=>$id), array('flagged'=>$changeFlag));

            if($updateResult){
                $crntFlag = $db->get('forum', array('id'=>$id), 'flagged');
                if($crntFlag->flagged == 1){
                    $response->status = 'flagged';
                }else{
                    $response->status = 'unflagged';
                }
            }else{
                $response->status = 'error';
            }

        }
    }
}

$site->json($response);
?>