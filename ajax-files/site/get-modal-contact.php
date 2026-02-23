<?php 
$response = new stdClass();
$response->status   = "error";
if(isset($_POST['fname'], $_POST['lname'], $_POST['cntry_code'], $_POST['phone'], $_POST['email'], $_POST['app_details'], $_POST['pref_time'], $_POST['pref_date'], $_POST['inq_type'], $_POST['message'])){

    $fname          = $site->esc($_POST['fname']);
    $lname          = $site->esc($_POST['lname']);
    $cod           = $site->esc($_POST['cntry_code']); 
    $phone          = $site->esc($_POST['phone']);
    $email          = $site->esc($_POST['email']);
    $app_details    = $site->esc($_POST['app_details']);
    $pref_time      = $site->esc($_POST['pref_time']);
    $pref_time      = $pref_time!=''?date('H:i:s', strtotime($pref_time)):NULL;
    $pref_date      = $site->esc($_POST['pref_date']);
    $pref_date      = $pref_date!=''?date('Y-m-d', strtotime($pref_date)):NULL;
    $inq_type       = $site->esc($_POST['inq_type']);
    $message        = $site->esc($_POST['message']);
    $gclid          = isset($_SESSION['gclid'])?$site->esc($_SESSION['gclid']):'';
    $ip             = $account->getUserIP();
    $subagree       = isset($_POST['subagree'])?1:0;
    $optagree       = isset($_POST['optagree'])?1:0;

    $token 			= $site->esc($_POST['modal_recaptcha_token']);
    $respCaptcha 	= $account->getGooglecaptchaResponse($token);

    if($fname!='' && $cod!='' && $phone!='' && $email!='' && $respCaptcha){
        $countryCode = $account->getCountryDetails($cod, $account->getCountryCode());
        $code = $countryCode['code'];
        $id = $db->insert('appointments', array('fname'=>$fname, 'lname'=>$lname, 'cntry_code'=>$code, 'phone'=>$phone, 'email'=>$email, 'appointment_details'=>$app_details, 'pref_time'=>$pref_time, 'pref_date'=>$pref_date, 'inq_type'=>$inq_type, 'message'=>$message, 'created_at'=>$datetime));

        if($id){
            $options = $db->options(array("title", "email"));
            
            $mail = '<table width:100%>
                <tr>
                    <th>Name</th>
                    <td>:</td>
                    <td>'.$fname.' '.$lname.'</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>:</td>
                    <td>'. $code.' '.$phone.'</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>:</td>
                    <td>'.$email.'</td>
                </tr>
                <tr>
                    <th>Inquiry Type</th>
                    <td>:</td>
                    <td>'.$inq_type.'</td>
                </tr>';
                if($inq_type == 'Appointment Scheduling'){
                    if($app_details!=''){
                        $mail.='<tr>
                            <th>Appointment Details</th>
                            <td>:</td>
                            <td>'.$app_details.'</td>
                        </tr>';
                    }
                    if($pref_time!=''){
                        $mail.='<tr>
                            <th>Preferred Time</th>
                            <td>:</td>
                            <td>'.date('h:i A', strtotime($pref_time)).'</td>
                        </tr>';
                    }
                    if($pref_date!=''){
                        $mail.='<tr>
                            <th>Preferred Date</th>
                            <td>:</td>
                            <td>'.date('d-m-Y', strtotime($pref_date)).'</td>
                        </tr>';
                    }
                }
                if($message!=''){
                    $mail.='<tr>
                        <th>Message</th>
                        <td>:</td>
                        <td>'.$message.'</td>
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

            $account->brevoMailSend($options->title, 'dr.amit@onlinespinecare.com', 'Appointment Form - '.$options->title, $mail);
            $account->brevoMailSend($options->title, 'support@ensembledigilabs.com', 'Appointment Form - '.$options->title, $mail);
            $resp = $account->brevoMailSend($options->title, 'mgmt@onlinespinecare.com', 'Appointment Form - '.$options->title, $mail);
            $response->status=$resp?'success':'error';
        }
    }
}
$site->json($response);
?>