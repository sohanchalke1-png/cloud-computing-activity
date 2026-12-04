<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Account</title>
    <link rel="stylesheet" href="style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>

<body>

<div class="account-container">

    <div class="account-card">

        <!-- PROFILE HEADER -->
        <div class="profile-header">
            <div class="profile-img">
                <?php echo strtoupper(substr($_SESSION['full_name'],0,1)); ?>
            </div>

            <div class="profile-info">
                <h2><?php echo $_SESSION['full_name']; ?></h2>
                <p><i class="fa-solid fa-envelope"></i> <?php echo $_SESSION['email']; ?></p>
            </div>
        </div>

        <!-- DETAILS -->
        <div class="details">

            <div class="details-row">
                <strong>User ID</strong>
                <span><?php echo $_SESSION['user_id']; ?></span>
            </div>

            <div class="details-row">
                <strong>Full Name</strong>
                <span><?php echo $_SESSION['full_name']; ?></span>
            </div>

            <div class="details-row">
                <strong>Email</strong>
                <span><?php echo $_SESSION['email']; ?></span>
            </div>

        </div>

        <!-- BUTTONS -->
        <div class="btns">
            <a href="edit_profile.php" class="btn edit-btn"><i class="fa-solid fa-pen"></i> Edit Profile</a>
            <a href="logout.php" class="btn logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>

    </div>

</div>

</body>
</html>