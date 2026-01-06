<?php
require_once __DIR__ . "/../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id      = $data['id'];
$name    = $data['name'];
$address = $data['address'];
$gender  = $data['gender'];
$age     = $data['age'];

$stmt = $conn->prepare(
    "UPDATE users SET name=?, address=?, gender=?, age=? WHERE id=?"
);

$stmt->bind_param(
    "sssii",
    $name,
    $address,
    $gender,
    $age,
    $id
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Profile updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Update failed"
    ]);
}
