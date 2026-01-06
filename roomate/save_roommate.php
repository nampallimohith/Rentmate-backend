<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$saved_user_id = $data['saved_user_id'];

$stmt = $conn->prepare(
    "INSERT INTO saved_roommates (user_id, saved_user_id)
     VALUES (?, ?)"
);

$stmt->bind_param("ii", $user_id, $saved_user_id);

if ($stmt->execute()) {
    echo json_encode(["status"=>true,"message"=>"Roommate saved"]);
} else {
    echo json_encode(["status"=>false,"message"=>"Failed"]);
}
