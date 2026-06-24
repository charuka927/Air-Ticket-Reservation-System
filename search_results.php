<?php 
session_start();
include("header.php"); 
include("config.php"); 

$from = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from']) : '';
$to = isset($_GET['to']) ? mysqli_real_escape_string($conn, $_GET['to']) : '';
$dep_date = isset($_GET['dep_date']) ? $_GET['dep_date'] : '';

$sql = "SELECT * FROM flights WHERE source LIKE '%$from%' AND destination LIKE '%$to%'";

if(!empty($dep_date)) {
    $sql .= " AND DATE(departure_time) = '$dep_date'";
}

$sql .= " ORDER BY departure_time ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results | CS Air</title>
    <link rel="stylesheet" href="flight_search.css">
    <style>
        .results-wrapper { max-width: 950px; margin: 120px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .mini-filter { background: #f0f2f5; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .flight-card { display: flex; justify-content: space-between; align-items: center; padding: 20px; border: 1px solid #eee; margin-bottom: 15px; border-radius: 10px; transition: 0.3s; }
        .flight-card:hover { border-color: #c7860e; transform: translateY(-2px); }
        .date-label { background: #041942; color: white; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; margin-bottom: 8px; display: inline-block; }
        .price-text { font-size: 22px; font-weight: bold; color: #c7860e; }
        .select-btn { background: #041942; color: white; padding: 10px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .select-btn:hover { background: #c7860e; }
    </style>
</head>
<body>

<div class="results-wrapper">
    
    <div class="mini-filter">
        <div>
            <strong>Route:</strong> <?php echo htmlspecialchars($from); ?> ➔ <?php echo htmlspecialchars($to); ?>
        </div>
        <form method="GET" style="display: flex; gap: 10px; align-items: center;">
            <input type="hidden" name="from" value="<?php echo $from; ?>">
            <input type="hidden" name="to" value="<?php echo $to; ?>">
            <label>Change Date:</label>
            <input type="date" name="dep_date" value="<?php echo $dep_date; ?>" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
            <button type="submit" style="background:#c7860e; color:white; border:none; padding:6px 15px; border-radius:4px; cursor:pointer;">Filter</button>
            <?php if(!empty($dep_date)): ?>
                <a href="search_results.php?from=<?php echo $from; ?>&to=<?php echo $to; ?>" style="text-decoration:none; font-size:12px; color:#d32f2f;">✕ Clear Date</a>
            <?php endif; ?>
        </form>
    </div>

    <h2 style="color:#041942; margin-top:0;">Available Flights</h2>
    <hr><br>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="flight-card">
                <div class="flight-main">
                    <span class="date-label"><?php echo date('D, d M Y', strtotime($row['departure_time'])); ?></span>
                    <h3 style="margin: 5px 0;"><?php echo $row['flight_name']; ?></h3>
                    <p style="color: #666; margin: 0;">🛫 <?php echo date('H:i A', strtotime($row['departure_time'])); ?> ➔ 🛬 <?php echo date('H:i A', strtotime($row['arrival_time'])); ?></p>
                </div>
                
                <div style="text-align: center;">
                    <p style="margin:0; font-size:13px; color:#888;">Seats Available</p>
                    <b style="font-size:18px;"><?php echo $row['seats_available']; ?></b>
                </div>

                <div style="text-align: right;">
                    <div class="price-text">LKR <?php echo number_format($row['price'], 2); ?></div>
                    <p style="font-size:12px; color:#777; margin-bottom:10px;">Per Passenger</p>
                    
                    <?php
                    if(isset($_SESSION['user_id'])) {
                        $bookingLink = "booking_form.php?flight_id=" . $row['id'];
                    } else {
                        $bookingLink = "register.php";
                    }
                    ?>
                    <a href="<?php echo $bookingLink; ?>" class="select-btn">Book Now</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 50px;">
            <h3 style="color: #888;">No flights found for this route.</h3>
            <p>Try searching for a different destination or clearing the date filter.</p>
            <a href="flight_search.php" style="color:#c7860e; font-weight:bold; text-decoration:none;">← Back to Search</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>