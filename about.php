<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Life SaverHub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>Life SaverHub</h2>
    <ul>
        <li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
        <li><a href="about.php"><i class="fa-solid fa-circle-info"></i> About Us</a></li>
        <li><a href="donate.php"><i class="fa-solid fa-hand-holding-droplet"></i> Donate</a></li>
        <li><a href="request.php"><i class="fa-solid fa-kit-medical"></i> Request</a></li>
        <li><a href="availability.php"><i class="fa-solid fa-droplet"></i> Availability</a></li>

        <?php if (isset($_SESSION['user_id'])) { ?>
            <li><a href="my_account.php"><i class="fa-solid fa-user"></i> My Account</a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php } else { ?>
            <li><a href="login.php"><i class="fa-solid fa-user"></i> Login/Register</a></li>
        <?php } ?>
    </ul>
</div>

<!-- Hero -->
<div class="hero">
    <h1>About Life SaverHub</h1>
    <p>We connect donors and patients to save lives</p>
</div>

<!-- About Content -->
<div class="container">

    <div class="card">
        <h2>Who We Are</h2>
        <p>
            Life SaverHub is a Blood Bank Management System designed to manage blood donors,
            blood stock, and emergency blood requests efficiently. Our platform connects donors
            with patients and hospitals in need of blood.
        </p>
    </div>

    <div class="card">
        <h2>Our Mission</h2>
        <p>
            Our mission is to ensure that no life is lost due to lack of blood. We aim to build
            a strong network of voluntary donors and provide quick access to blood during emergencies.
        </p>
    </div>

    <div class="card">
        <h2>Our Vision</h2>
        <p>
            To create a reliable and transparent blood donation system where every patient gets
            timely access to safe blood.
        </p>
    </div>

    <div class="card">
        <h2>Why Choose Us?</h2>
        <ul>
            <li>✔ Easy donor registration</li>
            <li>✔ Real-time blood availability</li>
            <li>✔ Quick blood request system</li>
            <li>✔ Secure and user-friendly platform</li>
            <li>✔ Helps save lives instantly</li>
        </ul>
    </div>

    <div class="card">
        <h2>Our Services</h2>
        <p><b>Blood Donation:</b> Register and donate blood easily.</p>
        <p><b>Blood Request:</b> Request blood in emergencies.</p>
        <p><b>Availability Check:</b> Search available blood stock.</p>
    </div>

</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">

        <div class="footer-column">
            <h3>Contact</h3>
            <p><b>Address:</b><br>
            Pune, Maharashtra</p>

            <p><b>Contact Number:</b><br>
            +91-9876543210</p>

            <p><b>Email:</b><br>
            lifesaverhub@gmail.com</p>
        </div>

        <div class="footer-column">
            <h3>Important Links</h3>
            <p><a href="availability.php">Search Blood Availability</a></p>
            <p><a href="donate.php">Donate Blood</a></p>
            <p><a href="request.php">Request Blood</a></p>
            <p><a href="login.php">User Login</a></p>
        </div>

        <div class="footer-column">
            <h3>Policies</h3>
            <p><a href="#">Terms & Conditions</a></p>
            <p><a href="#">Privacy Policy</a></p>
        </div>

    </div>
</footer>

</body>
</html>