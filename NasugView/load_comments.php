<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php";

// get review_id from query string
$review_id = $_GET['review_id'] ?? null;

if (!$review_id) {
    echo json_encode(["success" => false, "message" => "No review_id provided"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, username, comment, created_at FROM review_comments WHERE review_id = ? ORDER BY created_at ASC");
$stmt->bind_param("i", $review_id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = [
        "id" => $row['id'],
        "username" => $row['username'],
        "text" => $row['comment'],
        "date" => $row['created_at']
    ];
}

echo json_encode(["success" => true, "comments" => $comments]);
?>
