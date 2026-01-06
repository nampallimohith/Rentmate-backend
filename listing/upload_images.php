<?php
require_once "../config/db.php";

if (!isset($_POST['listing_id'])) {
    echo json_encode(["status" => false, "message" => "listing_id required"]);
    exit;
}

$listing_id = $_POST['listing_id'];
$upload_dir = "../uploads/listings/";

$response = [];

foreach ($_FILES['images']['name'] as $key => $name) {

    $tmp = $_FILES['images']['tmp_name'][$key];
    $filename = time() . "_" . basename($name);
    $target = $upload_dir . $filename;

    if (move_uploaded_file($tmp, $target)) {

        $stmt = $conn->prepare(
            "INSERT INTO listing_images (listing_id, image_path)
             VALUES (?, ?)"
        );
        $stmt->bind_param("is", $listing_id, $filename);
        $stmt->execute();

        $response[] = $filename;
    }
}

echo json_encode([
    "status" => true,
    "uploaded_images" => $response
]);
