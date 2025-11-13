<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include "db.php"; // ✅ make sure this connects to your DB

$uploadDir = "reviews/";
$baseURL = "http://192.168.0.169/NasugView/";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

function respond($success, $message, $extra = []) {
    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ Validate required fields
$required = ["product_id", "product_name", "username", "quality_rating", "value_rating", "comment"];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        respond(false, "Missing field: $field");
    }
}

$product_id = intval($_POST["product_id"]);
$product_name = trim($_POST["product_name"]);
$username = trim($_POST["username"]);
$quality_rating = intval($_POST["quality_rating"]);
$value_rating = intval($_POST["value_rating"]);
$comment = trim($_POST["comment"]);

$imagePath = null;

// ✅ Handle image upload
if (!empty($_FILES["image"]["name"])) {
    $fileTmp = $_FILES["image"]["tmp_name"];
    $fileName = uniqid("review_") . "_" . basename($_FILES["image"]["name"]);
    $targetPath = $uploadDir . $fileName;

    $imageFileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
    $allowedTypes = ["jpg", "jpeg", "png", "gif"];

    if (!in_array($imageFileType, $allowedTypes)) {
        respond(false, "Invalid file type. Only JPG, PNG, GIF allowed.");
    }

    if (move_uploaded_file($fileTmp, $targetPath)) {
        $imagePath = $baseURL . $targetPath;
    } else {
        respond(false, "Failed to upload image.");
    }
}

// ✅ Insert into product_reviews table
$sql = "INSERT INTO product_reviews 
        (product_id, product_name, username, quality_rating, value_rating, comment, image_path, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    respond(false, "SQL prepare failed: " . $conn->error);
}

// ✅ Correct bind format
$stmt->bind_param("issiiss",
    $product_id,
    $product_name,
    $username,
    $quality_rating,
    $value_rating,
    $comment,
    $imagePath
);

if ($stmt->execute()) {
    respond(true, "Review submitted successfully!", [
        "review_id" => $stmt->insert_id,
        "image_url" => $imagePath
    ]);
} else {
    respond(false, "Database insert failed: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
