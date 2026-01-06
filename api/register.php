<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . "/../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? "");
$email = trim($data['email'] ?? "");
$password = trim($data['password'] ?? "");
$role = trim($data['role'] ?? "roommate");
$age = intval($data['age'] ?? 0);
$gender = trim($data['gender'] ?? "");
$address = trim($data['address'] ?? "");

if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["status" => false, "message" => "Required fields missing"]);
    exit;
}

// 1. Check if user exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(["status" => false, "message" => "Email already registered"]);
    exit;
}

// 2. Hash password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// 3. Insert user
$sql = "INSERT INTO users (name, email, password, role, age, gender, address) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssiss", $name, $email, $passwordHash, $role, $age, $gender, $address);

if ($stmt->execute()) {
    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $stmt_otp = $conn->prepare("INSERT INTO otp_verifications (email, otp, type) VALUES (?, ?, 'register')");
    $stmt_otp->bind_param("ss", $email, $otp);
    $stmt_otp->execute();

    // Send OTP via Email
    require_once __DIR__ . "/mail_helper.php";
    $mailSent = sendOtpEmail($email, $otp, "Your Rentmate Registration Code");

    echo json_encode([
        "status" => true, 
        "message" => $mailSent ? "Registration successful. OTP sent to your email." : "Registration successful, but failed to send email.",
        "debug_otp" => $otp
    ]);
} else {
    echo json_encode(["status" => false, "message" => "Error: " . $conn->error]);
}
?>
