<?php
session_start();
include("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flight Search | CS Air</title>
    <link rel="stylesheet" href="flight_search.css">
</head>
<body>

<div class="search-container">
    <h2>Find Your Perfect Flight</h2>
    <form action="search_results.php" method="GET" class="search-form">
        <div class="form-row">
            <div class="input-group">
                <label>From</label>
                <input type="text" name="from" placeholder="Departure City (e.g. Colombo)" required>
            </div>
            <div class="input-group">
                <label>To</label>
                <input type="text" name="to" placeholder="Destination City (e.g. Male)" required>
            </div>
        </div>
        <div class="form-row">
            <div class="input-group">
                <label>Departure Date (Optional)</label>
                <input type="date" name="dep_date">
            </div>
            <div class="input-group">
                <label>Class</label>
                <select name="class">
                    <option value="Economy">Economy</option>
                    <option value="Business">Business</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="input-group">
                <label>Passengers</label>
                <input type="number" name="passengers" min="1" max="10" value="1">
            </div>
        </div>
        <button type="submit" class="search-btn">Search Flights</button>
    </form>
</div>
<br><br><br><br>

<?php include("footer.php"); ?>

</body>
</html>