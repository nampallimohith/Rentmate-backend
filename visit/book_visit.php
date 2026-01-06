<?php
$conn = new mysqli("localhost","root","","rentmate");

$data = json_decode(file_get_contents("php://input"), true);

$listing_id = $data['listing_id'];
$user_id    = $data['user_id'];
$visit_date = $data['visit_date'];

$stmt = $conn->prepare(
    "INSERT INTO visits (listing_id, user_id, visit_date)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("iis", $listing_id, $user_id, $visit_date);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Visit booked successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Visit booking failed"
    ]);
}
