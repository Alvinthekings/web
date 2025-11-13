<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Prevent PHP from printing warnings/notices to output
ini_set("display_errors", 0);
ini_set("log_errors", 1);
error_reporting(E_ALL);

include "db.php";

$baseURL = "http://192.168.0.169/NasugView/"; // adjust to your backend URL

// Query products table (removed business_id)
$sql = "SELECT product_id, name, price, category, media, created_at 
        FROM products 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Database query failed: " . $conn->error
    ]);
    $conn->close();
    exit;
}

$products = [];

while ($row = $result->fetch_assoc()) {
    $mediaArray = [];

    // Decode media column safely
    if (!empty($row["media"])) {
        $decoded = json_decode($row["media"], true);
        if (is_array($decoded)) {
            foreach ($decoded as $file) {
                $mediaArray[] = $baseURL . ltrim($file, "/");
            }
        }
    }

    $products[] = [
        "product_id"  => (int)$row["product_id"],
        "name"        => $row["name"],
        "price"       => (float)$row["price"],
        "category"    => $row["category"],
        "media"       => $mediaArray,
        "created_at"  => $row["created_at"],
    ];
}

echo json_encode([
    "success" => true,
    "products" => $products
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$conn->close();
?>
