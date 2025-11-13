<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

// Base URL for business images
$businessBaseURL = "http://192.168.0.169/NasugView/business/";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Query 3 least rated businesses
$sql = "SELECT name, address, category, rating, image_url 
        FROM businesses 
        ORDER BY rating ASC 
        LIMIT 3";

$result = $conn->query($sql);

$businesses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $imagePath = $row['image_url'];

        if (!empty($imagePath)) {
            // Only prepend base URL if not already a full URL
            if (strpos($imagePath, 'http') !== 0) {
                $imagePath = preg_replace('#^business/#', '', $imagePath);
                $imagePath = $businessBaseURL . $imagePath;
            }
        } else {
            $imagePath = $businessBaseURL . 'default.png'; // fallback
        }

        $businesses[] = [
            "name" => $row['name'],
            "location" => $row['address'],
            "category" => $row['category'],
            "rating" => (float)$row['rating'],
            "image" => $imagePath
        ];
    }
}

echo json_encode([
    "success" => true,
    "businesses" => $businesses
]);

$conn->close();
?>
