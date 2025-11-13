<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "db.php";

$business_name = $_GET['business_name'] ?? '';

if (empty($business_name)) {
    echo json_encode(["success" => false, "message" => "Missing business name"]);
    exit;
}

// ✅ Updated query: join with users to get fname, lname, and profile image if needed
$query = "
    SELECT r.username, r.excellent_rating, r.service_rating, r.comment, r.created_at, r.image_path,
           u.fname, u.lname, u.image AS profile_image
    FROM reviews r
    LEFT JOIN users u ON r.username = u.username
    WHERE r.business_name = ?
    ORDER BY r.created_at DESC
";

$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "SQL Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("s", $business_name);
$stmt->execute();
$result = $stmt->get_result();

$reviews = [];
$starCounts = [0, 0, 0, 0, 0]; // index 0 = 5 stars

$imageBase = "http://192.168.0.169/NasugView/reviews/";
$baseURL = "http://192.168.0.169/NasugView/";

while ($row = $result->fetch_assoc()) {
    // Calculate average rating
    $rating = ($row["excellent_rating"] + $row["service_rating"]) / 2;
    $rounded = round($rating);

    if ($rounded >= 1 && $rounded <= 5) {
        $starCounts[5 - $rounded]++;
    }

    $profileImage = $row["profile_image"] ? $baseURL . $row["profile_image"] : null;

    $reviews[] = [
        "username" => $row["username"],
        "fname" => $row["fname"],          // ✅ Added
        "lname" => $row["lname"],          // ✅ Added
        "excellent_rating" => (int)$row["excellent_rating"],
        "service_rating" => (int)$row["service_rating"],
        "rating" => $rating,
        "comment" => $row["comment"],
        "created_at" => $row["created_at"],
        "image_path" => $row["image_path"] ? $imageBase . $row["image_path"] : null,
        "profile_image" => $profileImage    // ✅ Optional profile image (if you display avatars later)
    ];
}

echo json_encode([
    "success" => true,
    "reviews" => $reviews,
    "star_counts" => $starCounts
]);

$conn->close();
?>