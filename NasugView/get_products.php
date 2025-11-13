<?php
header("Content-Type: application/json");
include 'db.php';

$baseURL = "http://192.168.0.169/NasugView/"; // Make sure this points to your server

// ✅ Added: Optional filter for business_id
$business_id = isset($_GET['business_id']) ? intval($_GET['business_id']) : 0;

// ✅ Modified: Added condition for filtering products by business_id if provided
if ($business_id > 0) {
    $sql = "SELECT product_id, name, price, category, image, media 
            FROM products 
            WHERE business_id = $business_id 
            ORDER BY product_id DESC";
} else {
    $sql = "SELECT product_id, name, price, category, image, media 
            FROM products 
            ORDER BY product_id DESC";
}

$result = $conn->query($sql);

$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Ensure media is always an array
        $mediaArray = [];

        // If 'media' column has JSON array, decode it
        if (!empty($row['media'])) {
            $decoded = json_decode($row['media'], true);
            if (is_array($decoded)) {
                $mediaArray = array_map(fn($file) => $baseURL . ltrim($file, '/'), $decoded);
            }
        }

        // If 'image' exists and mediaArray is empty, use image as first media
        if (!empty($row['image'])) {
            $imageURL = $baseURL . ltrim($row['image'], '/');
            if (empty($mediaArray)) {
                $mediaArray[] = $imageURL;
            }
        }

        $products[] = [
            'product_id' => (int)$row['product_id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'category' => $row['category'],
            'media' => $mediaArray,
        ];
    }
}

echo json_encode($products, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$conn->close();
?>

