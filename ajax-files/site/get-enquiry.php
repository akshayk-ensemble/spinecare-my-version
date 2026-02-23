<?php 
$response = new stdClass();
$response->status   = "error";
if(isset($_POST['name'], $_POST['email'], $_POST['cntry_code'], $_POST['phone'])){
    $name       = $site->esc($_POST['name']);
    $email      = $site->esc($_POST['email']);
	$cod 		= $site->esc($_POST['cntry_code']);
    $phone      = $site->esc($_POST['phone']);
    $comments   = $site->esc($_POST['comments']);
    $gclid      = isset($_SESSION['gclid'])?$site->esc($_SESSION['gclid']):'';
    $ip         = $account->getUserIP();
    $subagree  	= isset($_POST['subagree'])?1:0;
    $optagree   = isset($_POST['optagree'])?1:0;
    
    $token 			= $site->esc($_POST['main_recaptcha_token']);
    $respCaptcha 	= $account->getGooglecaptchaResponse($token);

    if($name!='' && $cod!='' && $phone!='' && $email!='' && $respCaptcha){
    	$countryCode = $account->getCountryDetails($cod, $account->getCountryCode());
        $code = $countryCode['code'];
        $options = $db->options(array("title", "email"));
		
        $mail = '<table width:100%>
	      	<tr>
	        	<th>Name</th>
	        	<td>:</td>
	        	<td>'.$name.'</td>
	      	</tr>
	        <tr>
	        	<th>Phone</th>
	        	<td>:</td>
	        	<td>'.$code.' '.$phone.'</td>
	      	</tr>
	      	<tr>
	        	<th>Email</th>
	        	<td>:</td>
	        	<td>'.$email.'</td>
	      	</tr>';
			if($comments!=''){
				$mail.='<tr>
					<th>Comments</th>
					<td>:</td>
					<td>'.$comments.'</td>
				</tr>';
			}
			if($gclid!=''){
				$mail.='<tr>
					<th>GCLID</th>
					<td>:</td>
					<td>'.$gclid.'</td>
				</tr>';
			}
			if($ip!=''){
				$mail.='<tr>
					<th>IP</th>
					<td>:</td>
					<td>'.$ip.'</td>
				</tr>';
			}
	    $mail.='</table>';

	    //Subscription Section
        if($subagree == 1){
            $checkSub = $db->get('subscribers', array('email'=>$email), 'id');
            if($checkSub == false){
                $subid = $db->insert('subscribers', array('email'=>$email, 'subscribed_at'=>$datetime));

                if($subid){
                    $msg = '<div style="width:100%">
                        <p style="line-height: 20px;margin-bottom:15px;">We have a new subscriber to our newsletter! Below are the details of the latest sign-up:</p>
                        <p style="text-align:center margin-bottom:15px;">Email : <strong>'.$email.'</strong></p>
                        <p>Please ensure that this email address is added to our mailing list and that the user receives our upcoming newsletters.</p>
                    </div>';
            
                    $account->brevoMailSend($options->title, 'support@ensembledigilabs.com', 'Newsletter Subscription - '.$options->title, $msg);
                    $account->brevoMailSend($options->title, 'dr.amit@onlinespinecare.com', 'Newsletter Subscription - '.$options->title, $msg);
                    $account->brevoMailSend($options->title, 'mgmt@onlinespinecare.com', 'Newsletter Subscription - '.$options->title, $msg); 
                }
            }
        }

        //SMS Opt Section
        if($optagree == 1){
            $checkOpt = $db->get('sms_opted', array('phone'=>$phone), 'id');
            if($checkOpt == false){
                $name = $fname.' '.$lname;
                $optid = $db->insert('sms_opted', array('name'=>$name, 'phone'=>$phone, 'created_at'=>$datetime));
            }
        }

		$account->brevoMailSend($options->title, 'dr.amit@onlinespinecare.com', 'Enquiry - '.$options->title, $mail);
		$account->brevoMailSend($options->title, 'support@ensembledigilabs.com', 'Enquiry - '.$options->title, $mail);
	    $resp = $account->brevoMailSend($options->title, 'mgmt@onlinespinecare.com', 'Enquiry - '.$options->title, $mail);
        $response->status=$resp?'success':'error';
    }
}
$site->json($response);
?>