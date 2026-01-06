<?php
require_once "../config/db.php";

$listing_id = $_GET['listing_id'];

$result = $conn->query(
    "SELECT image_path FROM listing_images WHERE listing_id = $listing_id"
);

$images = [];

while ($row = $result->fetch_assoc()) {
    $images[] = [
        "image_url" => "http://localhost/rentmate/uploads/listings/" . $row['image_path']
    ];
}

echo json_encode($images);
