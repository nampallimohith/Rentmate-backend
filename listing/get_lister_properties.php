<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

$sql = "
    SELECT id as property_id, title, address, price, 
    view_count as views,
    property_type as type, 'Active' as status, image_url as imageUrl
    FROM listings
    WHERE user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$properties = [];
while ($row = $result->fetch_assoc()) {
    $row['views'] = ($row['views'] ?? "0") . " views";
    $properties[] = $row;
}

echo json_encode([
    "status" => true,
    "data" => $properties
]);
?>
