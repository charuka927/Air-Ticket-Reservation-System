<?php
session_start();
include("config.php");

// Accept return parameter (GET or POST)
$return = '';
if(isset($_REQUEST['return'])){
    // sanitize simple CRLF chars
    $return = preg_replace('/[\r\n]/', '', $_REQUEST['return']);
}

function is_safe_return($u){
    if(empty($u)) return false;
    // disallow absolute URLs
    if(strpos($u, 'http://') !== false || strpos($u, 'https://') !== false) return false;
    if(strpos($u, '//') !== false) return false;
    // allow common internal pages with querystrings
    return (bool)preg_match('/^[a-z0-9_\.\-\/\?=&]+$/i', $u);
}

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if($password == $row['password'] || password_verify($password, $row['password'])){
            
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            // Determine redirect target
            $redirect_to = ($row['role'] == 'admin') ? 'admin_dashboard.php' : 'index.php';

            // Preference: POST return param (from hidden input), then top-level $return
            $requested = '';
            if(isset($_POST['return']) && is_safe_return($_POST['return'])){
                $requested = $_POST['return'];
            } elseif(is_safe_return($return)){
                $requested = $return;
            }

            if(!empty($requested) && $row['role'] != 'admin'){
                header('Location: ' . $requested);
                exit();
            }

            header("Location: $redirect_to");
            exit();
        }else {
            $back = $return ? '?return=' . urlencode($return) : '';
            echo "<script>alert('Invalid Password'); window.location.href='login.php{$back}';</script>";
        }

    } else {
        $back = $return ? '?return=' . urlencode($return) : '';
        echo "<script>alert('User Not Found'); window.location.href='login.php{$back}';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CS Air - Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="container">
    <h2>CS Air - Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <?php if(!empty($return)): ?>
            <input type="hidden" name="return" value="<?php echo htmlspecialchars($return); ?>">
        <?php endif; ?>
        <button type="submit" name="login">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
</div>

</body>
</html>
