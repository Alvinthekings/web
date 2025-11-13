<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$review_id = $data["review_id"] ?? null;
$action = $data["action"] ?? null;
$username = $data["username"] ?? null;

if (!$review_id || !$action || !$username) {
    echo json_encode(["success" => false, "message" => "Invalid input"]);
    exit;
}

if ($action === "like") {
    // check if user already liked
    $check = $conn->prepare("SELECT id FROM review_likes WHERE review_id=? AND username=?");
    $check->bind_param("is", $review_id, $username);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // already liked -> unlike
        $stmt = $conn->prepare("DELETE FROM review_likes WHERE review_id=? AND username=?");
        $stmt->bind_param("is", $review_id, $username);
        $stmt->execute();
    } else {
        // not liked -> insert
        $stmt = $conn->prepare("INSERT INTO review_likes (review_id, username) VALUES (?, ?)");
        $stmt->bind_param("is", $review_id, $username);
        $stmt->execute();
    }
}

// get updated like count
$count = $conn->prepare("SELECT COUNT(*) as total FROM review_likes WHERE review_id=?");
$count->bind_param("i", $review_id);
$count->execute();
$result = $count->get_result()->fetch_assoc();

// check if current user liked
$checkLiked = $conn->prepare("SELECT 1 FROM review_likes WHERE review_id=? AND username=?");
$checkLiked->bind_param("is", $review_id, $username);
$checkLiked->execute();
$isLiked = $checkLiked->get_result()->num_rows > 0;

echo json_encode([
    "success" => true,
    "like_count" => $result["total"],
    "is_liked" => $isLiked
]);
?>
