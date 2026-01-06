<?php
require_once "../config/db.php";

$result = $conn->query("SELECT * FROM subscriptions");

$plans = [];
while ($row = $result->fetch_assoc()) {
    $plans[] = $row;
}

echo json_encode($plans);
