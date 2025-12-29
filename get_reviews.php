<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include "db.php";

$hotel_id = intval($_GET['hotel_id'] ?? 0);

if ($hotel_id <= 0) {
    echo json_encode(['error' => 'Invalid hotel ID']);
    exit;
}

// Get averages
$query = "
    SELECT 
        COUNT(*) as review_count,
        AVG(cleanliness) as avg_cleanliness,
        AVG(service) as avg_service,
        AVG(rooms) as avg_rooms,
        AVG(location) as avg_location,
        AVG(value) as avg_value
    FROM hotel_reviews 
    WHERE hotel_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$result = $stmt->get_result();
$averages = $result->fetch_assoc();

if (!$averages['review_count']) {
    echo json_encode([
        'review_count' => 0,
        'overall' => 0,
        'averages' => [
            'cleanliness' => 0,
            'service' => 0,
            'rooms' => 0,
            'location' => 0,
            'value' => 0
        ],
        'reviews' => []
    ]);
    exit;
}

// Calculate overall
$overall = (
    floatval($averages['avg_cleanliness']) +
    floatval($averages['avg_service']) +
    floatval($averages['avg_rooms']) +
    floatval($averages['avg_location']) +
    floatval($averages['avg_value'])
);

// Get recent reviews for display
$stmt2 = $conn->prepare("
    SELECT cleanliness, service, rooms, location, value, review_text, submitted_at
    FROM hotel_reviews 
    WHERE hotel_id = ? 
    ORDER BY submitted_at DESC 
    LIMIT 20
");
$stmt2->bind_param("i", $hotel_id);
$stmt2->execute();
$reviews_result = $stmt2->get_result();

$reviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $row['total_score'] = $row['cleanliness'] + $row['service'] + $row['rooms'] + $row['location'] + $row['value'];
    $reviews[] = $row;
}

echo json_encode([
    'review_count' => (int)$averages['review_count'],
    'overall' => round($overall, 1),
    'averages' => [
        'cleanliness' => round(floatval($averages['avg_cleanliness']), 1),
        'service' => round(floatval($averages['avg_service']), 1),
        'rooms' => round(floatval($averages['avg_rooms']), 1),
        'location' => round(floatval($averages['avg_location']), 1),
        'value' => round(floatval($averages['avg_value']), 1)
    ],
    'reviews' => $reviews
]);

$stmt->close();
$stmt2->close();
mysqli_close($conn);
?>