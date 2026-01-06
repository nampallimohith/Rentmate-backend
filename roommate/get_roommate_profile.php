<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT u.name, u.age, u.role as job, u.email, p.lifestyle, p.preferred_location as city 
    FROM users u 
    LEFT JOIN roommate_preferences p ON u.id = p.user_id 
    WHERE u.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(["status" => false, "message" => "User not found"]);
    exit;
}

// Mocking additional data for now
$detail = [
    "name" => $user['name'],
    "age" => (int)$user['age'],
    "job" => $user['job'],
    "phone" => "9123456789",
    "email" => $user['email'],
    "city" => $user['city'] ?? "Chennai",
    "profile_image" => "https://ui-avatars.com/api/?name=" . urlencode($user['name']),
    "match_score" => 95,
    "about" => "Looking for a friendly roommate who values cleanliness and quiet nights.",
    "lifestyle" => [
        "Smoking" => "No",
        "Drinking" => "Occasionally",
        "Pets" => "Allowed"
    ],
    "interests" => ["Reading", "Cooking", "Trekking"]
];

echo json_encode([
    "status" => true,
    "data" => $detail
]);
?>
