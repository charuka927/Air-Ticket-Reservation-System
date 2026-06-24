<?php
session_start();
include("config.php");
include("header.php");

// Get flight_id from GET
$flight_id = isset($_GET['flight_id']) ? intval($_GET['flight_id']) : 0;
if(!$flight_id){
    header("Location: index.php");
    exit();
}

// Fetch flight details
$sql = "SELECT id, flight_name, source, destination, departure_time, price FROM flights WHERE id = $flight_id";
$result = mysqli_query($conn, $sql);
if(!$result || mysqli_num_rows($result) === 0){
    header("Location: index.php");
    exit();
}

$flight = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Flight | CS Air</title>
    <link rel="stylesheet" href="flight_search.css">
    <style>
        .booking-wrapper { max-width: 700px; margin: 120px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
        .flight-summary { background:#f7f9fb; padding:15px; border-radius:8px; margin-bottom:20px; }
        .form-row { display:flex; gap:10px; }
        .form-group { margin-bottom:12px; width:100%; }
        label { display:block; font-weight:600; margin-bottom:6px; }
        input[type="text"], input[type="date"] { width:100%; padding:10px; border-radius:6px; border:1px solid #ddd; }
        .submit-btn { background:#041942; color:#fff; padding:12px 20px; border:none; border-radius:6px; cursor:pointer; }
        .submit-btn:hover { background:#c7860e; }
    </style>
</head>
<body>

<div class="booking-wrapper">
    <h2>Booking Details</h2>

    <div class="flight-summary">
        <h3><?php echo htmlspecialchars($flight['flight_name']); ?></h3>
        <p><strong>Route:</strong> <?php echo htmlspecialchars($flight['source']); ?> ➔ <?php echo htmlspecialchars($flight['destination']); ?></p>
        <p><strong>Departure:</strong> <?php echo date('D, d M Y - H:i A', strtotime($flight['departure_time'])); ?></p>
        <p><strong>Price:</strong> LKR <?php echo number_format($flight['price'], 2); ?> per passenger</p>
    </div>

    <form action="process_booking.php" method="POST">
        <input type="hidden" name="flight_id" value="<?php echo intval($flight_id); ?>">

        <div class="form-group">
            <label for="name">Passenger Full Name</label>
            <input type="text" id="name" name="name" placeholder="Full name" required>
        </div>

        <div class="form-group">
            <label for="nic">NIC / National ID</label>
            <input type="text" id="nic" name="nic" placeholder="NIC or National ID" required>
        </div>

        <div class="form-group">
            <label for="passport">Passport Number (optional)</label>
            <input type="text" id="passport" name="passport" placeholder="Passport number">
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" required>
        </div>

        <div class="form-group">
            <label for="seats">Number of Seats</label>
            <input type="number" id="seats" name="seats" min="1" max="10" required>
        </div>

        <div style="text-align:right; margin-top:10px;">
            <button type="submit" class="submit-btn">Continue to Confirm</button>
        </div>
    </form>
</div>

<?php include("footer.php"); ?>
</body>
</html>
