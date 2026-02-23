<?php
$response = new stdClass();
$response->status   = "error";
if(isset($_POST['email'])) {
    $email = $site->esc($_POST['email']);

    if($site->is_mail($email)){
        $checkEmail = $db->get('subscribers', array('email'=>$email), 'id');
        if($checkEmail==false){
           
            $id = $db->insert('subscribers', array('email'=>$email, 'subscribed_at'=>$datetime));

            if($id){
                $options = $db->options(array("title", "email"));
                $msg = '<div style="width:100%">
                    <p style="line-height: 20px;margin-bottom:15px;">We have a new subscriber to our newsletter! Below are the details of the latest sign-up:</p>
                    <p style="text-align:center margin-bottom:15px;">Email : <strong>'.$email.'</strong></p>
                    <p>Please ensure that this email address is added to our mailing list and that the user receives our upcoming newsletters.</p>
                </div>';
            
                $account->brevoMailSend($options->title, 'dr.amit@onlinespinecare.com', 'Newsletter Subscription - '.$options->title, $msg);
                $account->brevoMailSend($options->title, 'support@ensembledigilabs.com', 'Newsletter Subscription - '.$options->title, $msg);
                $resp = $account->brevoMailSend($options->title, 'mgmt@onlinespinecare.com', 'Newsletter Subscription - '.$options->title, $msg); 
                $response->status=$resp?'success':'error';
            }

        }else{
            $response->status = 'subscribed';
        }
    }
}
$site->json($response);
?>