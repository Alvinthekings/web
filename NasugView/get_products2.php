<?php
header("Content-Type: application/json");
include 'db.php';

$baseURL = "http://192.168.254.105/NasugView/";

// ✅ Get business_id from GET parameter
$business_id = isset($_GET['business_id']) ? intval($_GET['business_id']) : 0;

if ($business_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing business_id'
    ]);
    exit;
}

// ✅ Fetch only products for that business
$sql = "SELECT product_id, business_id, name, price, category, created_at, media, reviews 
        FROM products 
        WHERE business_id = ?
        ORDER BY product_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $business_id);
$stmt->execute();
$result = $stmt->get_result();

$products = [];

while ($row = $result->fetch_assoc()) {
    $mediaArray = [];

    // ✅ Decode media JSON if it exists
    if (!empty($row['media'])) {
        $decoded = json_decode($row['media'], true);
        if (is_array($decoded)) {
            $mediaArray = array_map(fn($file) => $baseURL . ltrim($file, '/'), $decoded);
        }
    }

    $products[] = [
        'product_id' => (int)$row['product_id'],
        'business_id' => (int)$row['business_id'],
        'name' => $row['name'],
        'price' => (float)$row['price'],
        'category' => $row['category'],
        'created_at' => $row['created_at'],
        'media' => $mediaArray,
        'reviews' => $row['reviews'] ?? null
    ];
}

echo json_encode([
    'success' => true,
    'message' => 'Products loaded successfully',
    'products' => $products
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
