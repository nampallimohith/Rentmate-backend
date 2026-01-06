<?php
$conn = new mysqli("localhost","root","","rentmate");

$data = json_decode(file_get_contents("php://input"), true);

$user_id       = $data['user_id'];
$title         = $data['title'];
$description   = $data['description'];
$rent          = $data['rent'];
$location      = $data['location'];
$city          = $data['city'];
$property_type = $data['property_type'];

$stmt = $conn->prepare(
    "INSERT INTO listings (user_id, title, description, rent, location, city, property_type)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ississs",
    $user_id,
    $title,
    $description,
    $rent,
    $location,
    $city,
    $property_type
);

if($stmt->execute()){
    echo json_encode([
        "status" => true,
        "message" => "Listing added successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to add listing"
    ]);
}
