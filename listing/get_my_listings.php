<?php
$conn = new mysqli("localhost","root","","rentmate");

$user_id = $_GET['user_id'];

$result = $conn->query(
    "SELECT * FROM listings WHERE user_id = $user_id"
);

echo json_encode($result->fetch_all(MYSQLI_ASSOC));
