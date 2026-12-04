<?php
session_start();
include("db.php");

$message = "";
$message_type = "";

/* Form Submit */
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $last_donation_date = $_POST['last_donation_date'];

    if ($name == "" || $age == "" || $gender == "" || $blood_group == "" || $phone == "" || $address == "") {
        $message = "All fields are required!";
        $message_type = "error";
    } else {

        $query = "INSERT INTO donors (name, age, gender, blood_group, phone, address, last_donation_date)
                  VALUES ('$name', '$age', '$gender', '$blood_group', '$phone', '$address', '$last_donation_date')";

        if (mysqli_query($conn, $query)) {
            $message = "Donor Registered Successfully!";
            $message_type = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Blood - Life SaverHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>Life SaverHub</h2>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="donate.php">Donate</a></li>
        <li><a href="request.php">Request</a></li>
        <li><a href="availability.php">Availability</a></li>

        <?php if (isset($_SESSION['user_id'])) { ?>
            <li><a href="my_account.php">My Account</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php } else { ?>
            <li><a href="login.php">Login/Register</a></li>
        <?php } ?>
    </ul>
</div>

<!-- Hero -->
<div class="hero">
    <h1>Donate Blood</h1>
    <p>Your donation can save lives ❤️</p>
</div>

<!-- Form Section -->
<div class="container">
    <div class="card">

        <h2>Donor Registration Form</h2>

        <?php if($message != "") { ?>
            <div class="<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-row">
                <input type="text" name="name" placeholder="Full Name">
                <input type="number" name="age" placeholder="Age">
            </div>

            <div class="form-row">
                <select name="gender">
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <select name="blood_group">
                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>
            </div>

            <div class="form-row">
                <input type="text" name="phone" placeholder="Phone Number">
                <input type="date" name="last_donation_date">
            </div>

            <div class="form-row">
                <input type="text" name="address" placeholder="Address">
            </div>

            <button type="submit" name="submit" class="btn">Register Donor</button>

        </form>

    </div>
</div>

</body>
</html>