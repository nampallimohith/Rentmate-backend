<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email'], $data['otp'])) {
    echo json_encode(["status" => false, "message" => "Missing fields"]);
    exit;
}

$email = $data['email'];
$otp = $data['otp'];

$stmt = $conn->prepare("SELECT id FROM otp_verifications WHERE email = ? AND otp = ? AND created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)");
$stmt->bind_param("ss", $email, $otp);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    // Mark user as verified
    $update = $conn->prepare("UPDATE users SET is_verified = 1 WHERE email = ?");
    $update->bind_param("s", $email);
    $update->execute();
    
    // Clean up
    $cleanup = $conn->prepare("DELETE FROM otp_verifications WHERE email = ? AND otp = ?");
    $cleanup->bind_param("ss", $email, $otp);
    $cleanup->execute();
    
    echo json_encode(["status" => true, "message" => "OTP verified successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Invalid or expired OTP"]);
}
?>
