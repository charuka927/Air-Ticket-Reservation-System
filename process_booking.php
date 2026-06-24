<?php
session_start();
include('config.php');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: index.php');
    exit();
}

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit();
}

$uid = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$fid = isset($_POST['flight_id']) ? intval($_POST['flight_id']) : 0;
$seats = isset($_POST['seats']) ? intval($_POST['seats']) : 1;

$name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
$nic = isset($_POST['nic']) ? mysqli_real_escape_string($conn, $_POST['nic']) : '';
$passport = isset($_POST['passport']) ? mysqli_real_escape_string($conn, $_POST['passport']) : '';
$dob = isset($_POST['dob']) ? mysqli_real_escape_string($conn, $_POST['dob']) : '';

if(!$fid || empty($name) || empty($nic) || empty($dob)){
    echo "<p>Missing required information. <a href=\"booking_form.php?flight_id=$fid\">Go back</a></p>";
    exit();
}

$flightRes = mysqli_query($conn, "SELECT price FROM flights WHERE id=$fid");
if(!$flightRes || mysqli_num_rows($flightRes) === 0){
    echo "<p>Selected flight not found.</p>";
    exit();
}
$flightRow = mysqli_fetch_assoc($flightRes);
$total_price = $flightRow['price'] * $seats;

$year = date('Y');
$randomPart = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
$booking_reference = "CS-{$year}-" . substr($randomPart, 0, 4);

mysqli_begin_transaction($conn);
try {
    $status = 'pending';
    $insertBookingSql = "INSERT INTO bookings (booking_reference, user_id, flight_id, total_price, status, seats_booked) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertBookingSql);
    
    $bind_ref = (string)$booking_reference;
    $bind_user = (int)$uid;
    $bind_flight = (int)$fid;
    $bind_price = (float)$total_price;
    $bind_status = (string)$status;
    $bind_seats = (int)$seats;

    mysqli_stmt_bind_param($stmt, 'siidsi', $bind_ref, $bind_user, $bind_flight, $bind_price, $bind_status, $bind_seats);
    mysqli_stmt_execute($stmt);
    
    $booking_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    $insertPassengerSql = "INSERT INTO passengers (booking_id, name, passport_number, nic, dob) VALUES (?, ?, ?, ?, ?)";
    $pstmt = mysqli_prepare($conn, $insertPassengerSql);
    mysqli_stmt_bind_param($pstmt, 'issss', $booking_id, $name, $passport, $nic, $dob);
    mysqli_stmt_execute($pstmt);
    mysqli_stmt_close($pstmt);

    mysqli_commit($conn);

} catch (Exception $e) {
    mysqli_roll_back($conn);
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit();
}
?>

<!DOCTYPE html>

<html>

<head>

    <title>Booking Confirmed | CS Air</title>

    <link rel="stylesheet" href="index.css">

    <style>

        .confirm-wrapper { max-width:700px; margin:120px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,0.06); text-align:center; }

        .ref { font-size:22px; color:#041942; font-weight:700; }

        .details { margin-top:15px; color:#555; }

        .btn { display:inline-block; margin-top:20px; background:#041942; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; }

    </style>

</head>

<body>



<div class="confirm-wrapper">

    <h2>Booking Confirmed</h2>

    <p class="ref">Reference: <?php echo htmlspecialchars($booking_reference); ?></p>

    <p class="details">Your booking has been confirmed. Booking ID: <?php echo $booking_id; ?></p>

    <a class="btn" href="index.php">Return to Home</a>

    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>

        <a class="btn" href="bookings.php">View Bookings</a>

    <?php else: ?>

        <a class="btn" href="bookings.php">View My Bookings</a>

    <?php endif; ?>

</div>



<?php include('footer.php'); ?>

</body>

</html> 

