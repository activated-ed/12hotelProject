<?php 
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');  // OK for local dev, remove/restrict in production

include "db.php";  // Make sure this defines $conn correctly (mysqli)

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'Invalid or missing ID']);
    exit;
}

$id = intval($_GET['id']);  // Still good as a first check

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ?");
$stmt->bind_param("i", $id);  // "i" = integer
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $hotel = $result->fetch_assoc();
    echo json_encode($hotel);
} else {
    echo json_encode(['error' => 'Hotel not found in database']);
}

$stmt->close();
mysqli_close($conn);
?>