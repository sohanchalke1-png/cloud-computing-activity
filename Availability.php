<?php
session_start();
include("db.php");

$result = null;

if (isset($_POST['search'])) {
    $blood_group = $_POST['blood_group'];

    if ($blood_group != "") {
        $query = "SELECT * FROM blood_stock WHERE blood_group='$blood_group'";
    } else {
        $query = "SELECT * FROM blood_stock";
    }

    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Availability - Life SaverHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <h2>Life SaverHub</h2>
    <ul>
        <li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
        <li><a href="about.php"><i class="fa-solid fa-circle-info"></i> About</a></li>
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
    <h1>Blood Availability</h1>
    <p>Search available blood stock instantly</p>
</div>

<!-- Search Section -->
<div class="container">
    <div class="card">

        <h2>Search Blood Group</h2>

        <form method="POST">
            <div class="form-row">
                <select name="blood_group">
                    <option value="">All Blood Groups</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>

                <button type="submit" name="search" class="btn">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
            </div>
        </form>

    </div>
</div>

<!-- Result Section -->
<div class="container">
    <div class="table-card">

        <h2>Available Blood Stock</h2>

        <table>
            <tr>
                <th>Blood Group</th>
                <th>Units Available</th>
            </tr>

            <?php
            if ($result != null && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><span class="blood"><?php echo $row['blood_group']; ?></span></td>
                <td><?php echo $row['quantity']; ?></td>
            </tr>
            <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="2">No data found</td>
            </tr>
            <?php } ?>
        </table>

    </div>
</div>

</body>
</html>