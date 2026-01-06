<?php
$conn = new mysqli("localhost","root","","rentmate");

$result = $conn->query(
    "SELECT listings.*, users.name 
     FROM listings 
     JOIN users ON listings.user_id = users.id
     ORDER BY listings.created_at DESC"
);

echo json_encode($result->fetch_all(MYSQLI_ASSOC));
