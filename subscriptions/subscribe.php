<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$subscription_id = $data['subscription_id'];
$payment_mode = $data['payment_mode']; // UPI / Card / Cash

/* Get subscription */
$plan = $conn->query(
    "SELECT * FROM subscriptions WHERE id = $subscription_id"
)->fetch_assoc();

$start_date = date("Y-m-d");
$end_date = date("Y-m-d", strtotime("+{$plan['duration_days']} days"));

/* Save payment */
$stmt1 = $conn->prepare(
    "INSERT INTO payments (user_id, amount, payment_mode, status)
     VALUES (?, ?, ?, 'success')"
);
$stmt1->bind_param("ids", $user_id, $plan['price'], $payment_mode);
$stmt1->execute();

/* Activate subscription */
$stmt2 = $conn->prepare(
    "INSERT INTO user_subscriptions 
    (user_id, subscription_id, start_date, end_date)
    VALUES (?, ?, ?, ?)"
);
$stmt2->bind_param(
    "iiss", $user_id, $subscription_id, $start_date, $end_date
);
$stmt2->execute();

echo json_encode([
    "status" => true,
    "message" => "Subscription activated",
    "valid_till" => $end_date
]);
