<link rel="stylesheet" href="header.css">

<div class="header" id="mainHeader">
    <div class="logo">
        <img src="images/logo.png" alt="CS Air Logo">
        <h1>CS Air</h1>
    </div>

    <div class="menu-toggle" id="menuToggle">
        ☰
    </div>

    <div class="nav-links" id="navLinks">
        <a href="index.php">Home</a>
        <a href="flight_search.php">Flights</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="bookings.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Signup</a>
        <?php endif; ?>
    </div>
</div>

<script>
let lastScrollTop = 0;
const header = document.getElementById("mainHeader");
const toggle = document.getElementById("menuToggle");
const nav = document.getElementById("navLinks");

window.addEventListener("scroll", function() {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop) {
        header.classList.add("hide");
    } else {
        header.classList.remove("hide");
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
});

// Mobile menu toggle
toggle.addEventListener("click", function(){
    nav.classList.toggle("active");
});
</script>