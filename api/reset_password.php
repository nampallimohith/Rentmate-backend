<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email'], $data['new_password'])) {
    echo json_encode(["status" => false, "message" => "Missing fields"]);
    exit;
}

$email = $data['email'];
$newPassword = password_hash($data['new_password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $newPassword, $email);

if ($stmt->execute()) {
    // Also clear any forgot password OTPs
    $clear = $conn->prepare("DELETE FROM otp_verifications WHERE email = ? AND type = 'forgot_password'");
    $clear->bind_param("s", $email);
    $clear->execute();
    
    echo json_encode(["status" => true, "message" => "Password reset successful"]);
} else {
    echo json_encode(["status" => false, "message" => "Failed to reset password"]);
}
?>
