<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required"]);
    exit;
}

// 1. Active Listings
$listings = $conn->query("SELECT COUNT(*) as count FROM listings WHERE user_id = $user_id")->fetch_assoc();

// 2. New Applicants
$applicants = $conn->query("
    SELECT COUNT(*) as count FROM applications a
    JOIN listings l ON a.listing_id = l.id
    WHERE l.user_id = $user_id AND a.status = 'pending'
")->fetch_assoc();

// 3. Total Views
$views = $conn->query("
    SELECT SUM(view_count) as count FROM listings
    WHERE user_id = $user_id
")->fetch_assoc();

// 4. Notifications
$notifications = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = $user_id AND is_read = 0")->fetch_assoc();

echo json_encode([
    "status" => true,
    "data" => [
        "active_listings" => (int)($listings['count'] ?? 0),
        "new_applicants" => (int)($applicants['count'] ?? 0),
        "total_views" => (int)($views['count'] ?? 0),
        "notifications" => (int)($notifications['count'] ?? 0)
    ]
]);
?>
