<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id'], $data['title'], $data['price'])) {
    echo json_encode(["status" => false, "message" => "Missing required fields"]);
    exit;
}

$user_id       = $data['user_id'];
$title         = $data['title'];
$price         = $data['price'];
$bhk_type      = $data['bhk_type'] ?? "";
$property_type = $data['property_type'] ?? "";
$address       = $data['address'] ?? "";
$description   = $data['description'] ?? "";
$amenities     = $data['amenities'] ?? "";
$image_url     = $data['image_url'] ?? "";
$occupancy     = $data['occupancy'] ?? "1/2";
$availability  = $data['availability'] ?? "• 1 left";

$stmt = $conn->prepare(
    "INSERT INTO listings (user_id, title, price, bhk_type, property_type, address, description, amenities, image_url, occupancy, availability)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "issssssssss",
    $user_id,
    $title,
    $price,
    $bhk_type,
    $property_type,
    $address,
    $description,
    $amenities,
    $image_url,
    $occupancy,
    $availability
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Property added successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to add property: " . $conn->error
    ]);
}
?>
