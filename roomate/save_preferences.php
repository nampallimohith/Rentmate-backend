<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$budget = $data['budget'];
$lifestyle = $data['lifestyle'];
$food = $data['food_preference'];
$smoking = $data['smoking'];
$drinking = $data['drinking'];

$stmt = $conn->prepare(
    "INSERT INTO roommate_preferences 
    (user_id, budget, lifestyle, food_preference, smoking, drinking)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param("idssii",
    $user_id, $budget, $lifestyle, $food, $smoking, $drinking
);

if ($stmt->execute()) {
    echo json_encode(["status"=>true,"message"=>"Preferences saved"]);
} else {
    echo json_encode(["status"=>false,"message"=>"Failed"]);
}
