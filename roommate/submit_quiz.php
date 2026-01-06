<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id'])) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

$user_id = $data['user_id'];
$lifestyle = $data['lifestyle'] ?? "";
$budget = $data['budget'] ?? 0;
$location = $data['preferred_location'] ?? "";

// For simplicity, we store the quiz answers as JSON in a new column if needed, 
// but for now, we'll update the main preferences.
$stmt = $conn->prepare(
    "INSERT INTO roommate_preferences (user_id, budget, lifestyle, preferred_location) 
     VALUES (?, ?, ?, ?) 
     ON DUPLICATE KEY UPDATE budget = VALUES(budget), lifestyle = VALUES(lifestyle), preferred_location = VALUES(preferred_location)"
);

$stmt->bind_param("idss", $user_id, $budget, $lifestyle, $location);

if ($stmt->execute()) {
    echo json_encode(["status" => true, "message" => "Preferences saved successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Failed to save preferences: " . $conn->error]);
}
?>
