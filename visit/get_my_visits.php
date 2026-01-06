<?php
$conn = new mysqli("localhost","root","","rentmate");

$user_id = $_GET['user_id'];

$result = $conn->query(
    "SELECT visits.*, listings.title, listings.location
     FROM visits
     JOIN listings ON visits.listing_id = listings.id
     WHERE visits.user_id = $user_id
     ORDER BY visits.visit_date DESC"
);

echo json_encode($result->fetch_all(MYSQLI_ASSOC));
