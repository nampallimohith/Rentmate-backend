<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user1 = $data['user1_id'];
$user2 = $data['user2_id'];

/* Check existing chat */
$check = $conn->query(
    "SELECT id FROM chats 
     WHERE (user1_id=$user1 AND user2_id=$user2)
        OR (user1_id=$user2 AND user2_id=$user1)"
);

if ($check->num_rows > 0) {
    echo json_encode($check->fetch_assoc());
    exit;
}

/* Create chat */
$stmt = $conn->prepare(
    "INSERT INTO chats (user1_id, user2_id) VALUES (?, ?)"
);
$stmt->bind_param("ii", $user1, $user2);
$stmt->execute();

echo json_encode([
    "chat_id" => $stmt->insert_id
]);
