<?php
include "db.php";

if (isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    $query = "INSERT INTO contact_messages (name, email, message)
              VALUES ('$name', '$email', '$msg')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Message sent successfully');</script>";
    } else {
        echo "<script>alert('Failed to send message');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact — Hotel Finder Nepal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Hotel Finder — Nepal</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="register.php">Register </a></li>
    </ul>
</nav>

<section class="contact-section">
    <h1>Contact Us</h1>
   <form class="contact-form" method="POST" action="contact.php">

       <input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Your Email" required>
<textarea name="message" placeholder="Your Message" required></textarea>
<button type="submit" name="send_message">Send Message</button>

    </form>
</section>


</body>
</html>