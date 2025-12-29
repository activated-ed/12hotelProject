<?php
include "db.php";  // Include the database connection

// Process form submission
if (isset($_POST['submit_hotel'])) {
    $hotel_name  = mysqli_real_escape_string($conn, $_POST['hotel_name']);
    $latitude    = floatval($_POST['latitude']);
    $longitude   = floatval($_POST['longitude']);
    $rating      = floatval($_POST['rating']);
    $image_url   = mysqli_real_escape_string($conn, $_POST['image']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $query = "INSERT INTO hotels (hotel_name, latitude, longitude, rating, image_url, description, created_at)
              VALUES ('$hotel_name', $latitude, $longitude, $rating, '$image_url', '$description', NOW())";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Hotel registered successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Hotel — Hotel Finder Nepal</title>
    <link rel="stylesheet" href="style.css"> <!-- Keep your existing CSS -->
    <style>
        /* Simple inline styling if style.css is missing */
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        .navbar { background: #333; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .navbar .logo { font-size: 1.5em; font-weight: bold; }
        .navbar ul { list-style: none; display: flex; gap: 20px; margin: 0; }
        .navbar ul li a { color: white; text-decoration: none; }
        .register-section { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .register-form input, .register-form textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .register-form button { background: #333; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; }
        .register-form button:hover { background: #555; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">Hotel Finder — Nepal</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="register.php">Register</a></li>
    </ul>
</nav>

<section class="register-section">
    <h1>Register Your Hotel</h1>

    <form class="register-form" method="POST" action="register.php">
        <input type="text" name="hotel_name" placeholder="Hotel Name" required>

        <input type="number" name="latitude" placeholder="Latitude (e.g., 27.7172)" 
               step="0.000001" min="-90" max="90" required>

        <input type="number" name="longitude" placeholder="Longitude (e.g., 85.3240)" 
               step="0.000001" min="-180" max="180" required>

        <input type="number" name="rating" placeholder="Rating (1-5)" 
               min="0" max="5" step="0.1" required>

        <input type="text" name="image" placeholder="Hotel Image URL (e.g. https://example.com/hotel.jpg)" required>

        <textarea name="description" rows="4" placeholder="Description (optional)"></textarea>

        <button type="submit" name="submit_hotel">Submit Hotel</button>
    </form>
</section>

</body>
</html>