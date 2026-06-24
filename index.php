<?php
session_start();

// if(!isset($_SESSION['user_id'])){
//     header("Location: login.php");
//     exit();
// }

?>

<!DOCTYPE html>
<html>
<head>
    <title>CS Air - Home</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<?php include("header.php"); ?>

<!-- Hero / Banner Section -->
<div class="hero">
    <h1>Fly Beyond Limits</h1>
    <p>Book your flights easily and explore the world with CS Air</p>
    <a href="flight_search.php" class="btn">Search Flights</a>
</div>

<!-- About Section -->
<div class="about">
    <h2>About CS Air</h2>
    <p>CS Air is a leading airline committed to providing safe, reliable, and comfortable air travel.  
    Our mission is to connect people and places while delivering the best travel experience for every passenger.</p>
</div>

<!-- Photo Gallery Section -->
<div class="gallery">
    <h2>Your Next Journey Awaits</h2>
    <div class="gallery-container">
        <img src="images/img1.png" alt="image1">
        <img src="images/img2.png" alt="image2">
        <img src="images/img3.png" alt="image3">
        <img src="images/img4.png" alt="image4">
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
