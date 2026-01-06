<?php
header("Content-Type: application/json");

// Direct connection to ensure no path issues with db.php
$conn = new mysqli("localhost", "root", "", "rentmate_official");

if ($conn->connect_error) {
    echo json_encode(["status" => false, "message" => "DB Connection failed: " . $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['listing_id'], $data['user_id'], $data['visit_date'], $data['visit_time'])) {
    echo json_encode(["status" => false, "message" => "Missing required fields"]);
    exit;
}

$listing_id = (int)$data['listing_id'];
$user_id    = (int)$data['user_id'];
$visit_date = $data['visit_date'];
$visit_time = $data['visit_time'];

$stmt = $conn->prepare(
    "INSERT INTO visits (listing_id, user_id, visit_date, visit_time, status)
     VALUES (?, ?, ?, ?, 'scheduled')"
);

$stmt->bind_param("iiss", $listing_id, $user_id, $visit_date, $visit_time);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Visit booked successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Visit booking failed: " . $conn->error
    ]);
}
?>
