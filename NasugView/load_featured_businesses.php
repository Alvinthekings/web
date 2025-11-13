<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

// Set your server URLs here
$businessBaseURL = "http://192.168.0.169/NasugView/business/";  // business images folder

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Query top 4 rated businesses
$sql = "SELECT name, address, category, rating, image_url 
        FROM businesses 
        ORDER BY rating DESC 
        LIMIT 4";

$result = $conn->query($sql);

$businesses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Make sure image URL is complete
       $imagePath = $row['image_url'];
if (!empty($imagePath)) {
    // Only prepend base URL if image_url does NOT already start with "http"
    if (strpos($imagePath, 'http') !== 0) {
        // Remove leading "business/" if already included
        $imagePath = preg_replace('#^business/#', '', $imagePath);
        $imagePath = $businessBaseURL . $imagePath;
    }
} else {
    $imagePath = $businessBaseURL . 'default.png'; // fallback
}

        $businesses[] = [
            "name" => $row['name'],
            "location" => $row['address'],  // use "location" to match RN code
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
