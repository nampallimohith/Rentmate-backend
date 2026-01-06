<?php
require_once "../config/db.php";

$location = $_GET['location'] ?? '';
$min_rent = $_GET['min_rent'] ?? 0;
$max_rent = $_GET['max_rent'] ?? 100000;

$sql = "SELECT * FROM listings WHERE 1=1";

if ($location != '') {
    $sql .= " AND location LIKE '%$location%'";
}

$sql .= " AND rent BETWEEN $min_rent AND $max_rent";

$result = $conn->query($sql);

$listings = [];

while ($row = $result->fetch_assoc()) {
    $listings[] = $row;
}

echo json_encode($listings);
