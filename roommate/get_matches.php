<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

// 1. Get current user's preferences
$prefResult = $conn->query("SELECT * FROM roommate_preferences WHERE user_id = $user_id");
$pref = $prefResult->fetch_assoc();

if (!$pref) {
    echo json_encode(["status" => true, "message" => "No preferences set", "data" => []]);
    exit;
}

$budget = $pref['budget'];
$min_budget = $budget - 5000;
$max_budget = $budget + 5000;

// 2. Find matching users
$sql = "
    SELECT u.id, u.name, u.age, u.role, p.budget, p.lifestyle, p.preferred_location
    FROM users u
    JOIN roommate_preferences p ON u.id = p.user_id
    WHERE u.id != $user_id
    AND p.budget BETWEEN $min_budget AND $max_budget
";

$result = $conn->query($sql);
$matches = [];

while ($row = $result->fetch_assoc()) {
    // Basic compatibility score calculation
    $score = 80; // Placeholder
    if ($row['preferred_location'] == $pref['preferred_location']) $score += 10;
    if (abs($row['budget'] - $budget) < 1000) $score += 10;

    $matches[] = [
        "user_id" => (int)$row['id'],
        "name" => $row['name'],
        "age" => (string)$row['age'],
        "job" => $row['role'],
        "compatibility_score" => min($score, 100),
        "tags" => ["Verified", "Matching Budget"],
        "habits" => [$row['lifestyle']],
        "warning" => null,
        "profile_pic" => "https://ui-avatars.com/api/?name=" . urlencode($row['name'])
    ];
}

echo json_encode([
    "status" => true,
    "message" => "Matches found",
    "data" => $matches
]);
?>
