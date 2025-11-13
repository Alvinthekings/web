<?php
include 'db.php';

// Check if required fields exist
if (!isset($_POST['business_id']) || !isset($_POST['name']) || !isset($_POST['price']) || !isset($_POST['category'])) {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
    exit;
}

$business_id = $conn->real_escape_string($_POST['business_id']);
$name        = $conn->real_escape_string($_POST['name']);
$price       = $conn->real_escape_string($_POST['price']);
$category    = $conn->real_escape_string($_POST['category']);
$imagePath   = null;

// Handle image upload if exists
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $imagePath = $targetFile;
    }
}

$sql = "INSERT INTO products (business_id, name, price, category, image) 
        VALUES ('$business_id', '$name', '$price', '$category', " . 
        ($imagePath ? "'$imagePath'" : "NULL") . ")";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Product added successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
}

$conn->close();
?>