<?php
session_start();
include('config.php');
include('header.php');

if(!isset($_SESSION['user_id'])){
    header('Location: login.php?return=' . urlencode('bookings.php'));
    exit();
}

$user_id = intval($_SESSION['user_id']);

$sql = "SELECT b.id AS booking_id, b.booking_reference, b.total_price, b.status, 
               f.flight_name, f.source, f.destination, f.departure_time 
        FROM bookings b 
        LEFT JOIN flights f ON b.flight_id = f.id 
        WHERE b.user_id = $user_id 
        ORDER BY b.id DESC";

$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | CS Air</title>
    <link rel="stylesheet" href="bookings.css">
</head>
<body>

<div class="bookings-wrapper">
    <h2>My Bookings</h2>

    <?php if ($res && mysqli_num_rows($res) > 0): ?>
        <table class="booking-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Flight</th>
                    <th>Route</th>
                    <th>Departure</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['booking_reference']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['flight_name'] ?? 'N/A'); ?></td>
                        <td>
                            <?php 
                            if(!empty($row['source'])) {
                                echo htmlspecialchars($row['source'] . ' → ' . $row['destination']); 
                            } else {
                                echo 'N/A';
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['departure_time'] ?? 'N/A'); ?></td>
                        <td>LKR <?php echo number_format($row['total_price'], 2); ?></td>
                        <td>
                            <span class="status <?php echo strtolower($row['status']); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <h3 style="color:#333;">You have no upcoming bookings</h3>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
<?php include('footer.php'); ?>
