<?php
require_once "../config/db.php";

$user_id = $_GET['user_id'];

$sql = "
SELECT users.id, users.name, users.email
FROM saved_roommates
JOIN users ON users.id = saved_roommates.saved_user_id
WHERE saved_roommates.user_id = $user_id
";

$result = $conn->query($sql);

$saved = [];
while ($row = $result->fetch_assoc()) {
    $saved[] = $row;
}

echo json_encode($saved);
