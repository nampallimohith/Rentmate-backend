<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, title, message as content, type, is_read, created_at as time FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $row['is_unread'] = !(bool)$row['is_read'];
    $notifications[] = $row;
}

echo json_encode([
    "status" => true,
    "data" => $notifications
]);
?>
