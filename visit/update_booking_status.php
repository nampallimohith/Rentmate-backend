<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['booking_id'], $data['status'])) {
    echo json_encode(["status" => false, "message" => "Missing required fields"]);
    exit;
}

$booking_id = (int)$data['booking_id'];
$status     = $data['status'];

$stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $booking_id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Status updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to update status: " . $conn->error
    ]);
}
?>
