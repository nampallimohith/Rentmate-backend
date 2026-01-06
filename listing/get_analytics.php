<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

// 1. Performance data for each listing
$perfSql = "
    SELECT l.id, l.title as address, 
    l.view_count as views,
    (SELECT COUNT(*) FROM saved_roommates WHERE user_id = l.user_id) as saves -- Simplified logic
    FROM listings l
    WHERE l.user_id = ?
    ORDER BY views DESC
";

$stmt = $conn->prepare($perfSql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$performance = [];
$rank = 1;
$totalViews = 0;
while ($row = $result->fetch_assoc()) {
    $performance[] = [
        "rank" => $rank++,
        "title" => $row['address'],
        "views" => (int)$row['views'],
        "saves" => (int)$row['saves']
    ];
    $totalViews += (int)$row['views'];
}

echo json_encode([
    "status" => true,
    "data" => [
        "performance" => $performance,
        "total_views" => $totalViews,
        "total_saves" => 12, // Mocked
        "total_clicks" => 45, // Mocked
        "total_applicants" => 8 // Mocked
    ]
]);
?>
