<?php
session_start();
include("db.php");

$message = "";
$message_type = "";

/* Submit Form */
if (isset($_POST['submit'])) {

    $patient_name = trim($_POST['patient_name']);
    $blood_group = trim($_POST['blood_group']);
    $units_needed = trim($_POST['units_needed']);
    $phone = trim($_POST['phone']);

    if ($patient_name == "" || $blood_group == "" || $units_needed == "" || $phone == "") {
        $message = "All fields are required!";
        $message_type = "error";
    } else {

        $query = "INSERT INTO blood_requests (patient_name, blood_group, units_needed, phone, status)
                  VALUES ('$patient_name', '$blood_group', '$units_needed', '$phone', 'Pending')";

        if (mysqli_query($conn, $query)) {
            $message = "Blood Request Submitted Successfully!";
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
    <title>Request Blood - Life SaverHub</title>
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
    <h1>Request Blood</h1>
    <p>Submit your request and we will help you quickly</p>
</div>

<!-- Form Section -->
<div class="container">
    <div class="card">

        <h2>Blood Request Form</h2>

        <?php if ($message != "") { ?>
            <p class="<?php echo $message_type; ?>"><?php echo $message; ?></p>
        <?php } ?>

        <form method="POST">

            <div class="form-row">
                <input type="text" name="patient_name" placeholder="Patient Name">
                <input type="number" name="units_needed" placeholder="Units Needed">
            </div>

            <div class="form-row">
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

                <input type="text" name="phone" placeholder="Phone Number">
            </div>

            <button type="submit" name="submit" class="btn">
                <i class="fa-solid fa-paper-plane"></i> Submit Request
            </button>

        </form>

    </div>
</div>

</body>
</html>