<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$message = $data['message'];

$stmt = $conn->prepare(
    "INSERT INTO notifications (user_id, message)
     VALUES (?, ?)"
);

$stmt->bind_param("is", $user_id, $message);

if ($stmt->execute()) {
    echo json_encode(["status"=>true,"message"=>"Notification added"]);
} else {
    echo json_encode(["status"=>false,"message"=>"Failed"]);
}
