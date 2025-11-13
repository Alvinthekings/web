<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

include 'db.php';

// Enable full error visibility in JSON output
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 0);

set_exception_handler(function($e) {
    echo json_encode([
        "success" => false,
        "message" => "Uncaught Exception: " . $e->getMessage(),
        "trace" => $e->getTraceAsString()
    ]);
    exit;
});

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    echo json_encode([
        "success" => false,
        "message" => "PHP Error: $errstr in $errfile on line $errline"
    ]);
    exit;
});

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Get POST data
$business_id = $_POST['business_id'] ?? null;
$name        = $_POST['name'] ?? null;
$price       = $_POST['price'] ?? null;
$category    = $_POST['category'] ?? null;

// Validate required fields
if (!$business_id || !$name || !$price || !$category) {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
    exit;
}

// Upload directory (absolute path)
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        echo json_encode(["success" => false, "message" => "Failed to create uploads directory"]);
        exit;
    }
}

$mediaPaths = [];

// Check if files exist
if (empty($_FILES['media']) || empty($_FILES['media']['name'][0])) {
    echo json_encode(["success" => false, "message" => "No media files received"]);
    exit;
}

// Handle multiple uploads
foreach ($_FILES['media']['name'] as $index => $fileName) {
    $tmpName = $_FILES['media']['tmp_name'][$index];
    $targetFile = $uploadDir . time() . "_" . basename($fileName);

    if (move_uploaded_file($tmpName, $targetFile)) {
        // Use relative path for storage
        $mediaPaths[] = "uploads/" . basename($targetFile);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed to move uploaded file: $fileName",
            "tmp_name" => $tmpName,
            "target" => $targetFile
        ]);
        exit;
    }
}

// Encode media paths as JSON for DB
$mediaJson = !empty($mediaPaths) ? json_encode($mediaPaths) : null;

// Escape strings for SQL
$nameEscaped = $conn->real_escape_string($name);
$categoryEscaped = $conn->real_escape_string($category);
$mediaJsonEscaped = $mediaJson ? $conn->real_escape_string($mediaJson) : null;

// Insert into database
$sql = "INSERT INTO products (business_id, name, price, category, media, image)
        VALUES (
            '$business_id',
            '$nameEscaped',
            '$price',
            '$categoryEscaped',
            " . ($mediaJsonEscaped ? "'$mediaJsonEscaped'" : "NULL") . ",
            NULL
        )";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "success" => true,
        "message" => "Product added successfully",
        "product_id" => $conn->insert_id,
        "media" => $mediaPaths
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "DB Error: " . $conn->error
    ]);
}

$conn->close();
exit;
?>
