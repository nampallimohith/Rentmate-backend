<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once __DIR__ . "/../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, role, age, gender, address, is_verified, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    echo json_encode([
        "status" => true,
        "data" => $user
    ]);
} else {
    echo json_encode(["status" => false, "message" => "User not found"]);
}
?>
