<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$notification_id = $data['notification_id'];

$stmt = $conn->prepare(
    "UPDATE notifications SET is_read=1 WHERE id=?"
);

$stmt->bind_param("i", $notification_id);

if ($stmt->execute()) {
    echo json_encode(["status"=>true,"message"=>"Marked as read"]);
} else {
    echo json_encode(["status"=>false,"message"=>"Failed"]);
}
