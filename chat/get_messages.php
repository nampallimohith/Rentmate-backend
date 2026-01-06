<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$chat_id = $_GET['chat_id'] ?? null;
$user_id = $_GET['user_id'] ?? null;

if (!$chat_id || !$user_id) {
    echo json_encode(["status" => false, "message" => "Chat ID and User ID are required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT m.*, u.name as sender_name 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.chat_id = ?
    ORDER BY m.created_at ASC
");
$stmt->bind_param("i", $chat_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        "id" => (int)$row['id'],
        "chat_id" => (int)$row['chat_id'],
        "sender_id" => (int)$row['sender_id'],
        "sender_name" => $row['sender_name'],
        "content" => $row['content'],
        "created_at" => $row['created_at'],
        "is_mine" => ($row['sender_id'] == $user_id)
    ];
}

echo json_encode([
    "status" => true,
    "message" => "Messages retrieved",
    "data" => $messages
]);
?>
