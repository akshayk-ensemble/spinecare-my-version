<?php
require('application/vendor/autoload.php');

use RingCentral\SDK\SDK;
use RingCentral\SDK\Http\ApiException;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../application');
$dotenv->load();


$RECIPIENT = isset($_POST['cntry_code'], $_POST['phone']) 
    ? $_POST['cntry_code'] . $_POST['phone']
    : null;

if (!$RECIPIENT) {
    echo json_encode(['success' => false, 'error' => 'Phone number is required.']);
    exit;
}


// PATH PARAMETERS
$accountId = '937848035';
$extensionId = '937850035';

// Send OTP (you can replace with actual OTP logic)
$otp = rand(100000, 999999);
$text = "Your verification code for the Spine Care form is $otp. Enter it on the site to complete your submission.";
// OTP in session/database to verify later
$_SESSION['sent_otp'] = $otp;
$_SESSION['otp_expire'] = time() + 300; 


// POST BODY
$body = array(
    'from' => array(
        'phoneNumber' => '+16362524468' // Must be your RingCentral number
    ),
    'to' => array(
        array(
            'phoneNumber' => $RECIPIENT // Destination number (international)
        )
    ),
    'text' => $text
);

try {
    $rcsdk = new SDK(
        $_ENV['RC_APP_CLIENT_ID'],
        $_ENV['RC_APP_CLIENT_SECRET'],
        $_ENV['RC_SERVER_URL']
    );

    $platform = $rcsdk->platform();
    $platform->login([ "jwt" => $_ENV['RC_USER_JWT'] ]);

    $response = $platform->post(
        "/restapi/v1.0/account/{$accountId}/extension/{$extensionId}/sms",
        $body
    );

    echo json_encode(['success' => true]);

} catch (ApiException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    //echo json_encode(['success' => true, 'otp' => $otp]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
