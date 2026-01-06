<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

// Get all applications for all listings owned by this lister
$sql = "
    SELECT a.id as booking_id, a.status, u.id as user_id, u.name, l.title as applied_for, 
    '85k' as income, 750 as credit_score, '2026-02-01' as move_in_date,
    'https://ui-avatars.com/api/?background=random&name=' as profile_image
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN listings l ON a.listing_id = l.id
    WHERE l.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$applicants = [];
while ($row = $result->fetch_assoc()) {
    $row['profile_image'] .= urlencode($row['name']);
    $applicants[] = $row;
}

echo json_encode([
    "status" => true,
    "data" => $applicants
]);
?>
