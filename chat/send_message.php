<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$chat_id = $data['chat_id'];
$sender_id = $data['sender_id'];
$message = $data['message'];

$stmt = $conn->prepare(
    "INSERT INTO messages (chat_id, sender_id, message)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("iis", $chat_id, $sender_id, $message);

if ($stmt->execute()) {
    echo json_encode(["status"=>true]);
} else {
    echo json_encode(["status"=>false]);
}
