<?php
$conn = new mysqli("localhost","root","","rentmate");

$data = json_decode(file_get_contents("php://input"), true);

$listing_id = $data['listing_id'];
$user_id    = $data['user_id'];

$stmt = $conn->prepare(
    "INSERT INTO applications (listing_id, user_id)
     VALUES (?, ?)"
);

$stmt->bind_param("ii", $listing_id, $user_id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Applied successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Application failed"
    ]);
}
