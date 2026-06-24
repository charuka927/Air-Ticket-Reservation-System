<?php
session_start();

// Ensure security: check if the user is an admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

include('config.php');

// Accept or decline booking logic
if(isset($_GET['action']) && isset($_GET['booking_id'])){
    $booking_id = intval($_GET['booking_id']);
    $action = $_GET['action'];
    
    if($action == 'accept'){
        mysqli_query($conn, "UPDATE bookings SET status='confirmed' WHERE id=$booking_id");
    } elseif($action == 'decline'){
        mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE id=$booking_id");
    }
    header("Location: admin_dashboard.php?page=bookings");
    exit();
}

// Delete flight logic
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM flights WHERE id=$id");
    header("Location: admin_dashboard.php?page=flights");
    exit();
}

// Update & Add flight logic
if(isset($_POST['update_flight']) || isset($_POST['add_flight'])){
    $flight_name = mysqli_real_escape_string($conn, $_POST['flight_name']);
    $source = mysqli_real_escape_string($conn, $_POST['source']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $seats = intval($_POST['seats_available']);
    $price = floatval($_POST['price']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);

    if(isset($_POST['update_flight'])){
        $id = intval($_POST['flight_id']);
        mysqli_query($conn, "UPDATE flights SET flight_name='$flight_name', source='$source', destination='$destination', departure_time='$departure_time', arrival_time='$arrival_time', seats_available='$seats', price='$price', class='$class' WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO flights (flight_name, source, destination, departure_time, arrival_time, seats_available, price, class) VALUES ('$flight_name','$source','$destination','$departure_time','$arrival_time','$seats','$price','$class')");
    }
    header("Location: admin_dashboard.php?page=flights");
    exit();
}

// Retrieve flight data for editing
$edit_row = null;
if(isset($_GET['page']) && $_GET['page'] == 'flights' && isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $edit_res = mysqli_query($conn, "SELECT * FROM flights WHERE id=$edit_id");
    if(mysqli_num_rows($edit_res) > 0) $edit_row = mysqli_fetch_assoc($edit_res);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css?v=1.1">
    <style>
        .action-link { text-decoration: none !important; font-weight: bold; }
        .edit-btn { color: #c7860e !important; }
        .delete-btn { color: #d32f2f !important; }
        .accept-btn { color: #28a745 !important; }
        .decline-btn { color: #d32f2f !important; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">🏠 Dashboard</a>
    <a href="admin_dashboard.php?page=flights">✈️ Flights</a>
    <a href="admin_dashboard.php?page=bookings">📅 Bookings</a>
    <a href="admin_dashboard.php?page=users">👥 Users</a>
    <a href="logout.php" style="margin-top: auto; color: #ff4d4d;">🚪 Logout</a>
</div>

<div class="main-content">
    <div class="header"><h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1></div>

    <div class="container">
        <?php if(isset($_GET['page']) && $_GET['page'] == 'flights'): ?>
            <div class="form-box">
                <h2><?php echo $edit_row ? 'Update Flight' : 'Add New Flight'; ?></h2>
                <form method="POST">
                    <?php if($edit_row): ?><input type="hidden" name="flight_id" value="<?php echo $edit_row['id']; ?>"><?php endif; ?>
                    <input type="text" name="flight_name" placeholder="Flight Name" required value="<?php echo $edit_row ? htmlspecialchars($edit_row['flight_name']) : ''; ?>">
                    <input type="text" name="source" placeholder="Source" required value="<?php echo $edit_row ? htmlspecialchars($edit_row['source']) : ''; ?>">
                    <input type="text" name="destination" placeholder="Destination" required value="<?php echo $edit_row ? htmlspecialchars($edit_row['destination']) : ''; ?>">
                    <input type="datetime-local" name="departure_time" required value="<?php echo $edit_row ? date('Y-m-d\TH:i', strtotime($edit_row['departure_time'])) : ''; ?>">
                    <input type="datetime-local" name="arrival_time" required value="<?php echo $edit_row ? date('Y-m-d\TH:i', strtotime($edit_row['arrival_time'])) : ''; ?>">
                    <input type="number" name="seats_available" placeholder="Seats" required value="<?php echo $edit_row ? $edit_row['seats_available'] : ''; ?>">
                    <input type="number" step="0.01" name="price" placeholder="Price" required value="<?php echo $edit_row ? $edit_row['price'] : ''; ?>">
                    <select name="class" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="Economy" <?php echo ($edit_row && $edit_row['class'] == 'Economy') ? 'selected' : ''; ?>>Economy</option>
                        <option value="Business" <?php echo ($edit_row && $edit_row['class'] == 'Business') ? 'selected' : ''; ?>>Business</option>
                    </select>
                    <button type="submit" name="<?php echo $edit_row ? 'update_flight' : 'add_flight'; ?>"><?php echo $edit_row ? 'Update' : 'Add'; ?> Flight</button>
                    <?php if($edit_row): ?><a href="admin_dashboard.php?page=flights" style="display:block; text-align:center; color:#666;">Cancel</a><?php endif; ?>
                </form>
            </div>
            <div class="table-box">
                <h2>Manage Flights</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Flight</th>
                        <th>Class</th>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Seats</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM flights ORDER BY id DESC");
                    while($r = mysqli_fetch_assoc($res)){
                        echo "<tr>
                            <td>{$r['id']}</td>
                            <td>{$r['flight_name']}</td>
                            <td>{$r['class']}</td>
                            <td>{$r['source']} to {$r['destination']}</td>
                            <td>".date('M d, H:i', strtotime($r['departure_time']))."</td>
                            <td>".date('M d, H:i', strtotime($r['arrival_time']))."</td>
                            <td>{$r['seats_available']}</td>
                            <td>LKR " . number_format($r['price'], 2) . "</td>
                            <td>
                                <a href='?page=flights&edit={$r['id']}' class='action-link edit-btn'>Edit</a> | 
                                <a href='?delete={$r['id']}' class='action-link delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </table>
            </div>

        <?php elseif(isset($_GET['page']) && $_GET['page'] == 'bookings'): ?>
            <div class="table-box" style="width: 100%;">
                <h2>User Bookings</h2>
                <table>
                    <tr>
                        <th>Ref No</th>
                        <th>Flight ID</th>
                        <th>Seats</th>
                        <th>Price</th>
                        <th>Booking Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $booking_res = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
                    while($b = mysqli_fetch_assoc($booking_res)): 
                        $status = strtolower(trim($b['status']));
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($b['booking_reference']); ?></td>
                            <td><?php echo htmlspecialchars($b['flight_id']); ?></td>
                            <td><?php echo $b['seats_booked']; ?></td>
                            <td>LKR <?php echo number_format($b['total_price'], 2); ?></td>
                            <td><?php echo $b['booking_time']; ?></td>
                            <td>
                                <?php 
                                if($status == 'confirmed') echo '<b style="color:green;">Confirmed</b>';
                                elseif($status == 'cancelled') echo '<b style="color:red;">Cancelled</b>';
                                else echo '<b style="color:orange;">Pending</b>';
                                ?>
                            </td>
                            <td>
                                <?php if($status != 'confirmed' && $status != 'cancelled'): ?>
                                    <a href="?page=bookings&action=accept&booking_id=<?php echo $b['id']; ?>" class="action-link accept-btn">Accept</a> | 
                                    <a href="?page=bookings&action=decline&booking_id=<?php echo $b['id']; ?>" class="action-link decline-btn">Decline</a>
                                <?php else: ?>
                                    <span style="color:#999;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

        <?php elseif(isset($_GET['page']) && $_GET['page'] == 'users'): ?>
            <div class="table-box" style="width: 100%;">
                <h2>Registered Users</h2>
                <table>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
                    <?php
                    $u_res = mysqli_query($conn, "SELECT id, name, email, role FROM users ORDER BY id DESC");
                    while($u = mysqli_fetch_assoc($u_res)): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['name']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td>
                                <span style="padding: 3px 8px; border-radius: 4px; <?php echo $u['role']=='admin' ? 'background:#fff3cd; color:#c7860e;' : 'background:#e2e3e5; color:#041942;'; ?>">
                                    <?php echo ucfirst($u['role']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

        <?php else: ?>
            <div class="stats-container">
                <div class="stat-card"><h3>Total Flights</h3><p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM flights")); ?></p></div>
                <div class="stat-card"><h3>Total Bookings</h3><p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM bookings")); ?></p></div>
                <div class="stat-card"><h3>Total Users</h3><p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users")); ?></p></div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>