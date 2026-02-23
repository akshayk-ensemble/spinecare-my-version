<?php
require('application/vendor/autoload.php');

use RingCentral\SDK\SDK;
use RingCentral\SDK\Http\ApiException;

if (isset($_POST['cntry_code'], $_POST['phone'], $_POST['email'])) {
    $code = $site->esc($_POST['cntry_code']);

    $email = $_POST['email'];

    // Send OTP
    $otp = rand(100000, 999999);
    $_SESSION['sent_otp'] = $otp;
    $_SESSION['otp_expire'] = time() + 300;
    $options = $db->options(array("title", "email"));

    if ($code == 'US') {
        // SMS code using RingCentral (your existing logic)
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../application');
        $dotenv->load();

        $countryCode = $account->getCountryDetails($code, $account->getCountryCode());

        $RECIPIENT = $countryCode['code'] . $_POST['phone'];

        $accountId = '937848035';
        $extensionId = '937850035';

        $text = "Your verification code for the Spine Care form is $otp. Enter it on the site to complete your submission.";

        $body = [
            'from' => ['phoneNumber' => '+16362524468'],
            'to' => [['phoneNumber' => $RECIPIENT]],
            'text' => $text
        ];

        try {
            $rcsdk = new SDK(
                $_ENV['RC_APP_CLIENT_ID'],
                $_ENV['RC_APP_CLIENT_SECRET'],
                $_ENV['RC_SERVER_URL']
            );
            $platform = $rcsdk->platform();
            $platform->login(["jwt" => $_ENV['RC_USER_JWT']]);

            $platform->post("/restapi/v1.0/account/{$accountId}/extension/{$extensionId}/sms", $body);

            echo json_encode(['success' => true, 'msg'=>'Verification code has been sent to your phone number. Please enter it above to verify.']);
        } catch (ApiException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }

    } else {
        try {
           
            $mail = '<div style="max-width: 600px; background: #fff; padding: 30px; margin: auto; border-radius: 8px;">
                    <p>Hello,</p>
                    <p>Your verification code is:</p>
                    <h1 style="color: #007BFF;">'.$otp.'</h1>
                    <p>Please enter this code on the website to verify your identity. This code is valid for 5 minutes.</p>
                    <br>
                    <p>Thank you,<br>Spine Care Team</p>
                </div>';

            $resp = $account->brevoMailSend($options->title, $email, 'Verification Code - '.$options->title, $mail);
            if($resp){
                echo json_encode(['success' => true, 'msg'=>'Verification code has been sent to your email. Please enter it above to verify.']);
            }else{
                echo json_encode(['success' => false, 'error' => 'Unable to send verification code']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Unable to send verification code']);
        }
    }
    #### sending mail to seo
    $name           = isset($_POST['name'])?$site->esc($_POST['name']):'';
    $fname          = isset($_POST['fname'])?$site->esc($_POST['fname']):'';
    $lname          = isset($_POST['lname'])?$site->esc($_POST['lname']):'';
    $code           = $site->esc($_POST['cntry_code']);
    $phone          = $site->esc($_POST['phone']);
    $email          = $site->esc($_POST['email']);
    $inq_type       = isset($_POST['inq_type'])?$site->esc($_POST['inq_type']):'';
    $message        = isset($_POST['message'])?$site->esc($_POST['message']):'';
    $comments       = isset($_POST['comments'])?$site->esc($_POST['comments']):'';
    $gclid          = isset($_SESSION['gclid'])?$site->esc($_SESSION['gclid']):'';
    $ip             = $account->getUserIP();

    $mail = '<table width:100%>
        <tr>
            <th>Name</th>
            <td>:</td>
            <td>'.($name!=''?$name:$fname.' '.$lname).'</td>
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
        if($inq_type!=''){
            $mail.='<tr>
                <th>Inquiry Type</th>
                <td>:</td>
                <td>'.$inq_type.'</td>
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
        if($message!='' || $comments!=''){
            $mail.='<tr>
                <th>Message</th>
                <td>:</td>
                <td>'.($message!=''?$message:$comments).'</td>
            </tr>';
        }
    $mail.='</table>';
    $account->brevoMailSend($options->title, 'support@ensembledigilabs.com', $options->title.' Enquiry - Unverified', $mail);
} else {
    echo json_encode(['success' => false, 'error' => 'Required fields missing.']);
    exit;
}
?>
