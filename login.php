<?php
include("db.php");
session_start();

$message = "";
$message_type = "";

/* Register */
if (isset($_POST['register'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($full_name == "" || $email == "" || $phone == "" || $password == "" || $confirm_password == "") {
        $message = "All fields are required.";
        $message_type = "error";
    } elseif ($password != $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } else {
        $check_query = "SELECT * FROM users WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "Email already exists.";
            $message_type = "error";
        } else {
            $insert_query = "INSERT INTO users (full_name, email, phone, password)
                             VALUES ('$full_name', '$email', '$phone', '$password')";

            if (mysqli_query($conn, $insert_query)) {
                $message = "Registration successful. Please login.";
                $message_type = "success";
            } else {
                $message = "Registration failed.";
                $message_type = "error";
            }
        }
    }
}

/* Login */
if (isset($_POST['login'])) {
    $email = trim($_POST['login_email']);
    $password = trim($_POST['login_password']);

    if ($email == "" || $password == "") {
        $message = "Please enter email and password.";
        $message_type = "error";
    } else {
        $login_query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $login_result = mysqli_query($conn, $login_query);

        if (mysqli_num_rows($login_result) == 1) {
            $user = mysqli_fetch_assoc($login_result);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];

            header("Location: index.php");
            exit();
        } else {
            $message = "Invalid email or password.";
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
    <title>Login / Register - Life SaverHub</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>

<div class="auth-wrapper">
    <div class="auth-box">

        <!-- LEFT SIDE -->
        <div class="auth-left">
            <h1>Life SaverHub</h1>
            <p>
                Donate blood, save lives, and join our blood donor community.
                Your small step can save someone's life.
            </p>
        </div>

        <!-- RIGHT SIDE -->
        <div class="auth-right">

            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('login')">Login</button>
                <button class="tab-btn" onclick="showTab('register')">Register</button>
            </div>

            <?php if($message != "") { ?>
                <div class="msg <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <!-- Login Form -->
            <div id="login-form" class="form-box active">
                <h2 class="form-title">Welcome Back</h2>

                <form method="POST">
                    <label>Email Address</label>
                    <input type="email" name="login_email" required>

                    <label>Password</label>
                    <input type="password" name="login_password" required>

                    <button type="submit" name="login" class="login-btn">Login</button>
                </form>

                <div class="bottom-link">
                    New here? 
                    <a href="#" onclick="showTab('register'); return false;">Create an account</a>
                </div>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="form-box">
                <h2 class="form-title">Create Account</h2>

                <form method="POST">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>

                    <label>Email Address</label>
                    <input type="email" name="email" required>

                    <label>Phone Number</label>
                    <input type="text" name="phone" required>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>

                    <button type="submit" name="register" class="login-btn">Register</button>
                </form>

                <div class="bottom-link">
                    Already have an account? 
                    <a href="#" onclick="showTab('login'); return false;">Login here</a>
                </div>
            </div>

        </div>

    </div>
</div>
<script>
function showTab(tab) {
    let loginForm = document.getElementById("login-form");
    let registerForm = document.getElementById("register-form");
    let buttons = document.querySelectorAll(".tab-btn");

    loginForm.classList.remove("active");
    registerForm.classList.remove("active");
    buttons[0].classList.remove("active");
    buttons[1].classList.remove("active");

    if (tab === "login") {
        loginForm.classList.add("active");
        buttons[0].classList.add("active");
    } else {
        registerForm.classList.add("active");
        buttons[1].classList.add("active");
    }
}
</script>

</body>
</html>