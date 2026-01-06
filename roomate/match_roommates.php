<?php
require_once "../config/db.php";

$user_id = $_GET['user_id'];

$pref = $conn->query(
    "SELECT * FROM roommate_preferences WHERE user_id = $user_id"
)->fetch_assoc();

if (!$pref) {
    echo json_encode([]);
    exit;
}

$min_budget = $pref['budget'] - 2000;
$max_budget = $pref['budget'] + 2000;

$sql = "
SELECT users.id, users.name, roommate_preferences.*
FROM roommate_preferences
JOIN users ON users.id = roommate_preferences.user_id
WHERE roommate_preferences.user_id != $user_id
AND roommate_preferences.budget BETWEEN $min_budget AND $max_budget
AND roommate_preferences.food_preference = '{$pref['food_preference']}'
AND roommate_preferences.smoking = {$pref['smoking']}
AND roommate_preferences.drinking = {$pref['drinking']}
";

$result = $conn->query($sql);

$matches = [];
while ($row = $result->fetch_assoc()) {
    $matches[] = $row;
}

echo json_encode($matches);
