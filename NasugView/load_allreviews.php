<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

$username = $_GET['username'] ?? ''; // current logged-in user

$reviewsBaseURL = "http://192.168.0.169/NasugView/reviews/";
$baseURL = "http://192.168.0.169/NasugView/";

// ✅ Updated query: added u.fname, u.lname
$sql = "SELECT r.id, r.username, r.business_name, r.excellent_rating, r.service_rating, 
               r.comment, r.created_at, r.image_path, 
               u.image AS profile_image, u.fname, u.lname, 
               (SELECT COUNT(*) FROM review_likes l WHERE l.review_id = r.id) AS like_count,
               (SELECT COUNT(*) FROM review_comments c WHERE c.review_id = r.id) AS comment_count,
               EXISTS(SELECT 1 FROM review_likes l WHERE l.review_id = r.id AND l.username = ?) AS is_liked
        FROM reviews r
        LEFT JOIN users u ON r.username = u.username
        ORDER BY r.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$reviews = [];
while ($row = $result->fetch_assoc()) {
    $images = [];
    if (!empty($row['image_path'])) {
        $imgArray = explode(',', $row['image_path']);
        foreach ($imgArray as $img) {
            $images[] = $reviewsBaseURL . trim($img);
        }
    }

    $profileImage = $row['profile_image'] ? $baseURL . $row['profile_image'] : null;

    $reviews[] = [
        "id" => $row['id'],
        "username" => $row['username'],
        "fname" => $row['fname'],      // ✅ Added
        "lname" => $row['lname'],      // ✅ Added
        "business_name" => $row['business_name'],
        "excellent_rating" => $row['excellent_rating'],
        "service_rating" => $row['service_rating'],
        "comment" => $row['comment'],
        "created_at" => $row['created_at'],
        "images" => $images,
        "profile_image" => $profileImage,
        "like_count" => (int)$row['like_count'],
        "comment_count" => (int)$row['comment_count'],
        "is_liked" => (bool)$row['is_liked']
    ];
}

echo json_encode(["success" => true, "reviews" => $reviews]);

$conn->close();
?>