<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$result = $conn->query(
    "SELECT l.*, u.name as lister_name 
     FROM listings l
     JOIN users u ON l.user_id = u.id
     ORDER BY l.created_at DESC"
);

$properties = [];
while ($row = $result->fetch_assoc()) {
    $properties[] = [
        "id" => (int)$row['id'],
        "title" => $row['title'],
        "location" => $row['address'],
        "price" => "₹" . number_format($row['price']) . "/month",
        "tag1" => $row['bhk_type'],
        "tag2" => $row['property_type'],
        "imageUrl" => $row['image_url'],
        "occupancy" => $row['occupancy'] ?? "2/4",
        "availability" => $row['availability'] ?? "• 2 left"
    ];
}

echo json_encode([
    "status" => true,
    "data" => $properties
]);
?>
