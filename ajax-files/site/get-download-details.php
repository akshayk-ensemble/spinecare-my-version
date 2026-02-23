<?php
$response = new stdClass();
$response->status   = "error";

if(isset($_POST['name'], $_POST['cntry_code'], $_POST['phone'], $_POST['email'], $_POST['type'])){
	$name   = $site->esc($_POST['name']);
	$email  = $site->esc($_POST['email']);
    $code   = $site->esc($_POST['cntry_code']);
	$phone  = $site->esc($_POST['phone']);
    $type   = $site->esc($_POST['type']); 
    
    if($name!='' && $email!='' && $phone!='' && $type!=''){
        $options = $db->options(array("title"));
        $countryCode = $account->getCountryDetails($code, $account->getCountryCode());
        switch($type){
            case 'surgery':
                $lbl = 'Surgery Handbook';
                break;
            case 'injection':
                $lbl = 'Injection Handbook';
                break;
            default:
                $lbl = '';
                break;
        }

	    $mail = '<table width:100%>
	      	<tr>
	        	<th>Name</th>
	        	<td>:</td>
	        	<td>'.$name.'</td>
	      	</tr>
	        <tr>
	        	<th>Phone</th>
	        	<td>:</td>
	        	<td>'.$countryCode['code'].' '.$phone.'</td>
	      	</tr>
	      	<tr>
	        	<th>Email</th>
	        	<td>:</td>
	        	<td>'.$email.'</td>
	      	</tr>
              <tr>
              <th>Type</th>
              <td>:</td>
              <td>'.$lbl.'</td>
            </tr>
        </table>';

        $response->type = $type;

        $id = $db->insert('download_form', array('name'=>$name, 'email'=>$email, 'cntry_code'=>$code, 'phone'=>$phone, 'type'=>$type, 'created_at'=>$datetime));

        if($id){
            $account->brevoMailSend($options->title, 'dr.amit@onlinespinecare.com', 'Download '.$lbl.' - '.$options->title, $mail);
            $account->brevoMailSend($options->title, 'support@ensembledigilabs.com', 'Download '.$lbl.' - '.$options->title, $mail);
            $resp = $account->brevoMailSend($options->title, 'mgmt@onlinespinecare.com', 'Download '.$lbl.' - '.$options->title, $mail);
            $response->status=$resp?'success':'error';
        }
    }
}

$site->json($response);
?>