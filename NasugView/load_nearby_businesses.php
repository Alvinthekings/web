<?php
header('Content-Type: application/json; charset=UTF-8');
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'db.php';

if (!isset($_GET['lat']) || !isset($_GET['lon'])) {
    echo json_encode(['success' => false, 'message' => 'Missing latitude or longitude']);
    exit;
}

$lat = floatval($_GET['lat']);
$lon = floatval($_GET['lon']);
$radius = 5; // radius in kilometers

// Haversine formula to find nearby businesses
$sql = "
SELECT 
    id,
    name,
    image_url,
    address,
    category,
    rating,
    latitude,
    longitude,
    (
        6371 * acos(
            cos(radians(?)) * cos(radians(latitude)) *
            cos(radians(longitude) - radians(?)) +
            sin(radians(?)) * sin(radians(latitude))
        )
    ) AS distance
FROM businesses
HAVING distance <= ?
ORDER BY distance ASC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("dddi", $lat, $lon, $lat, $radius);
$stmt->execute();
$result = $stmt->get_result();

$businesses = [];
while ($row = $result->fetch_assoc()) {
    $row['image_url'] = 'http://192.168.0.169/NasugView/' . ltrim($row['image_url'], '/');

    $row['rating'] = isset($row['rating']) && $row['rating'] !== null ? floatval($row['rating']) : 0;
    $row['distance'] = round($row['distance'], 2);

    $businesses[] = $row;
}


echo json_encode([
    'success' => true,
    'message' => 'Nearby businesses loaded successfully',
    'businesses' => $businesses
]);

$stmt->close();
$conn->close();
?>
