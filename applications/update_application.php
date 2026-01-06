<?php
$conn = new mysqli("localhost","root","","rentmate");
$data = json_decode(file_get_contents("php://input"), true);
$app_id = $data['application_id'];
$status = $data['status']; // approved / rejected
$stmt = $conn->prepare(
    "UPDATE applications SET status=? WHERE id=?"
);
$stmt->bind_param("si", $status, $app_id);
if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Application updated"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Update failed"
    ]);
}
