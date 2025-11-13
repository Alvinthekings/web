<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include "db.php";

$sql = "SELECT id, name, image_url, address, category, rating, phone, hours, latitude, longitude FROM businesses ORDER BY rating DESC";
$result = mysqli_query($conn, $sql);

if ($result) {
    $businesses = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $businesses[] = [
            "id" => (int) $row["id"],
            "name" => $row["name"],
            "image_url" => "http://192.168.0.169/NasugView/" . $row["image_url"],
            "address" => $row["address"],
            "category" => $row["category"],
            "rating" => (float) $row["rating"],
            "phone" => $row["phone"] ?? "Not available",
            "hours" => $row["hours"] ?? "Not available",
            "latitude" => $row["latitude"] !== null ? (float)$row["latitude"] : 0,
            "longitude" => $row["longitude"] !== null ? (float)$row["longitude"] : 0,
        ];
    }

    echo json_encode(["success" => true, "businesses" => $businesses]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to load businesses"]);
}
