<?php
header('Content-Type: application/json');

$enteredOtp = $_POST['otp'] ?? '';
$validOtp = $_SESSION['sent_otp'] ?? null;
$expiresAt = $_SESSION['otp_expire'] ?? 0;

if (time() > $expiresAt) {
    echo json_encode(['success' => false, 'error' => 'OTP expired']);
    exit;
}

if ($enteredOtp == $validOtp) {
    $_SESSION['otp_verified'] = true;
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid OTP']);
}
