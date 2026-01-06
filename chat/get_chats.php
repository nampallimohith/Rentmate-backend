<?php
require_once "../config/db.php";

$user_id = $_GET['user_id'];

$sql = "
SELECT chats.id, 
       u1.name AS user1, 
       u2.name AS user2
FROM chats
JOIN users u1 ON chats.user1_id = u1.id
JOIN users u2 ON chats.user2_id = u2.id
WHERE chats.user1_id = $user_id OR chats.user2_id = $user_id
";

$result = $conn->query($sql);

$chats = [];
while ($row = $result->fetch_assoc()) {
    $chats[] = $row;
}

echo json_encode($chats);
