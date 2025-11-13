<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Show all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php"; // ✅ Make sure this connects to your DB

$baseURL = "http://192.168.0.169/NasugView/";

// Helper to safely return JSON
function respond($data) {
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

// Validate product_id
if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    respond(["success" => false, "message" => "Missing or invalid product_id"]);
}

$product_id = intval($_GET['product_id']);

// Fetch product details
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) respond(["success" => false, "message" => "SQL prepare failed: " . $conn->error]);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    respond(["success" => false, "message" => "Product not found"]);
}

$product = $result->fetch_assoc();

// Handle media (decode JSON field if exists)
$mediaArray = [];
if (!empty($product['media'])) {
    $decoded = json_decode($product['media'], true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $mediaArray = array_map(fn($file) => $baseURL . ltrim($file, '/'), $decoded);
    }
}

// Fallback to main image
$imageURL = !empty($product['image']) ? $baseURL . ltrim($product['image'], '/') : null;
if (empty($mediaArray) && $imageURL) $mediaArray[] = $imageURL;

// Fetch reviews for this product
$reviewsSql = "SELECT * FROM product_reviews WHERE product_id = ? ORDER BY created_at DESC";
$reviewsStmt = $conn->prepare($reviewsSql);
if (!$reviewsStmt) respond(["success" => false, "message" => "Reviews SQL prepare failed: " . $conn->error]);
$reviewsStmt->bind_param("i", $product_id);
$reviewsStmt->execute();
$reviewsResult = $reviewsStmt->get_result();

$reviewsArray = [];
while ($r = $reviewsResult->fetch_assoc()) {
    $reviewsArray[] = [
        "id" => (int)$r["id"],
        "product_id" => (int)$r["product_id"],
        "product_name" => $r["product_name"],
        "username" => $r["username"],
        "quality_rating" => (int)$r["quality_rating"],
        "value_rating" => (int)$r["value_rating"],
        "comment" => $r["comment"],
        "image_review" => $r["image_path"] ? $baseURL . ltrim($r["image_path"], '/') : null,
        "created_at" => $r["created_at"]
    ];
}

$response = [
    "success" => true,
    "product" => [
        "product_id" => (int)$product["product_id"],
        "business_id" => (int)$product["business_id"],
        "name" => $product["name"],
        "price" => (float)$product["price"],
        "category" => $product["category"],
        "image" => $imageURL,
        "media" => $mediaArray,
        "created_at" => $product["created_at"],
        "reviews" => $reviewsArray
    ]
];

respond($response);

$conn->close();
?>
