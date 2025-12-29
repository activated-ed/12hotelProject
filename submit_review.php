<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include "db.php";  // Your existing database connection file

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
    exit;
}

$hotel_id = intval($input['hotel_id'] ?? 0);
$cleanliness = intval($input['cleanliness'] ?? -1);
$service = intval($input['service'] ?? -1);
$rooms = intval($input['rooms'] ?? -1);
$location = intval($input['location'] ?? -1);
$value = intval($input['value'] ?? -1);
$review_text = trim($input['review_text'] ?? '');

// Basic validation
if ($hotel_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid hotel ID']);
    exit;
}

$validRatings = [$cleanliness, $service, $rooms, $location, $value];
if (array_filter($validRatings, fn($r) => $r < 0 || $r > 10)) {
    echo json_encode(['success' => false, 'error' => 'Ratings must be between 0 and 10']);
    exit;
}

// At least one rating > 0 OR some text
$hasRating = array_sum($validRatings) > 0;
$hasText = !empty($review_text);

if (!$hasRating && !$hasText) {
    echo json_encode(['success' => false, 'error' => 'Please provide at least one rating or a review text']);
    exit;
}

// Insert into database using prepared statement
$stmt = $conn->prepare("
    INSERT INTO hotel_reviews 
    (hotel_id, cleanliness, service, rooms, location, value, review_text) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("iiiiiiis", 
    $hotel_id, 
    $cleanliness, 
    $service, 
    $rooms, 
    $location, 
    $value, 
    $review_text
);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Review submitted successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}

$stmt->close();
mysqli_close($conn);
?>