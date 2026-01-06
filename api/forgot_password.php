<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";
require_once __DIR__ . "/mail_helper.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email'])) {
    echo json_encode(["status" => false, "message" => "Email is required"]);
    exit;
}

$email = trim($data['email']);

// 1. Check if user exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    echo json_encode(["status" => false, "message" => "Email not registered"]);
    exit;
}

// 2. Generate OTP
$otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

// 3. Store OTP
$clear = $conn->prepare("DELETE FROM otp_verifications WHERE email = ? AND type = 'forgot_password'");
$clear->bind_param("s", $email);
$clear->execute();

$stmt = $conn->prepare("INSERT INTO otp_verifications (email, otp, type) VALUES (?, ?, 'forgot_password')");
$stmt->bind_param("ss", $email, $otp);
$stmt->execute();

// 4. Send Email via Helper
$mailSent = sendOtpEmail($email, $otp, "Your Rentmate Password Reset Code");

if ($mailSent) {
    echo json_encode([
        "status" => true,
        "message" => "OTP sent successfully to your email.",
        "debug_otp" => $otp
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to send email, please check your server connection.",
        "debug_otp" => $otp
    ]);
}
?>