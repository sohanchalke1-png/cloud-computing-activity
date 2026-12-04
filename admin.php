<?php
session_start();
include("db.php");

$error = "";

/* LOGIN */
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}

/* LOGOUT */
if (isset($_GET['logout'])) {
    if (session_status() == PHP_SESSION_ACTIVE) {
        session_unset();
        session_destroy();
    }
    header("Location: admin.php");
    exit();
}

/* APPROVE REQUEST */
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    mysqli_query($conn, "UPDATE blood_requests SET status='Approved' WHERE id=$id");
    header("Location: admin.php?page=requests");
    exit();
}

/* REJECT REQUEST */
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    mysqli_query($conn, "UPDATE blood_requests SET status='Rejected' WHERE id=$id");
    header("Location: admin.php?page=requests");
    exit();
}

$page = $_GET['page'] ?? "dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Life SaverHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php if (!isset($_SESSION['admin'])) { ?>

<div class="admin-login-wrapper">
    <div class="admin-login-card">
        <h2>Admin Login</h2>

        <?php if ($error != "") { ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required>

            <div class="password-wrap">
                <input type="password" id="adminPassword" name="password" placeholder="Enter Password" required>
                <span class="eye-icon" onclick="toggleAdminPassword()">👁️</span>
            </div>

            <button type="submit" name="login" class="btn">Login</button>
        </form>
    </div>
</div>

<?php } else { ?>

<div class="admin-wrapper">

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="admin.php?page=donors"><i class="fa-solid fa-user"></i> Donors</a>
        <a href="admin.php?page=requests"><i class="fa-solid fa-file-medical"></i> Requests</a>
        <a href="admin.php?page=stock"><i class="fa-solid fa-droplet"></i> Stock</a>
        <a href="admin.php?logout=true"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">

        <div class="topbar">
            <h3>Welcome, <?php echo $_SESSION['admin']; ?> 👨‍⚕️</h3>
        </div>

        <?php
        if ($page == "dashboard") {
            $d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM donors"));
            $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM blood_requests"));
            $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) AS total FROM blood_stock"));

            $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM blood_requests WHERE status='Pending'"))['total'];
            $approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM blood_requests WHERE status='Approved'"))['total'];
            $rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM blood_requests WHERE status='Rejected'"))['total'];

            $stock_result = mysqli_query($conn, "SELECT * FROM blood_stock");
            $blood_labels = [];
            $blood_data = [];

            while ($row = mysqli_fetch_assoc($stock_result)) {
                $blood_labels[] = $row['blood_group'];
                $blood_data[] = $row['quantity'];
            }
        ?>
            <div class="stats">
                <div class="stat-box">
                    <h2><?php echo $d['total'] ?? 0; ?></h2>
                    <p>Total Donors</p>
                </div>

                <div class="stat-box">
                    <h2><?php echo $r['total'] ?? 0; ?></h2>
                    <p>Total Requests</p>
                </div>

                <div class="stat-box">
                    <h2><?php echo $s['total'] ?? 0; ?></h2>
                    <p>Total Units</p>
                </div>
            </div>

            <div style="display:flex; gap:20px; margin-top:20px; flex-wrap:wrap;">

    <!-- FIRST GRAPH -->
    <div class="panel-card" style="flex:1; min-width:300px;">
        <h2>Blood Requests Graph</h2>
        <div style="width:100%; height:300px;">
            <canvas id="requestChart"></canvas>
        </div>
    </div>

    <!-- SECOND GRAPH -->
    <div class="panel-card" style="flex:1; min-width:300px;">
        <h2>Blood Stock Graph</h2>
        <div style="width:100%; height:300px;">
            <canvas id="stockChart"></canvas>
        </div>
    </div>

</div>
            <div class="panel-card" style="margin-top:20px;">
                <h2>Dashboard Overview</h2>
                <p>Use the left menu to manage donors, blood requests, and blood stock.</p>
            </div>
        <?php } ?>

        <?php if ($page == "donors") {
            $result = mysqli_query($conn, "SELECT * FROM donors ORDER BY id DESC");
        ?>
            <div class="panel-card">
                <h2>All Donors</h2>
                <table class="admin-table">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                        <th>Phone</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['age']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['blood_group']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        <?php } ?>

        <?php if ($page == "requests") {
            $result = mysqli_query($conn, "SELECT * FROM blood_requests ORDER BY id DESC");
        ?>
            <div class="panel-card">
                <h2>Blood Requests</h2>
                <table class="admin-table">
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Blood Group</th>
                        <th>Units</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['patient_name']; ?></td>
                        <td><?php echo $row['blood_group']; ?></td>
                        <td><?php echo $row['units_needed']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td>
                            <?php if ($row['status'] == "Approved") { ?>
                                <span class="status-approved">Approved</span>
                            <?php } elseif ($row['status'] == "Rejected") { ?>
                                <span class="status-rejected">Rejected</span>
                            <?php } else { ?>
                                <span class="status-pending">Pending</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == "Pending") { ?>
                                <a href="admin.php?page=requests&approve=<?php echo $row['id']; ?>" class="small-btn approve-btn">Approve</a>
                                <a href="admin.php?page=requests&reject=<?php echo $row['id']; ?>" class="small-btn reject-btn">Reject</a>
                            <?php } else { ?>
                                No Action
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        <?php } ?>

        <?php if ($page == "stock") {
            $result = mysqli_query($conn, "SELECT * FROM blood_stock ORDER BY id DESC");
        ?>
            <div class="panel-card">
                <h2>Blood Stock</h2>
                <table class="admin-table">
                    <tr>
                        <th>ID</th>
                        <th>Blood Group</th>
                        <th>Units Available</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['blood_group']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        <?php } ?>

    </div>
</div>

<?php } ?>

<script>
function toggleAdminPassword() {
    var passwordField = document.getElementById("adminPassword");
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}

var chartCanvas = document.getElementById('requestChart');
if (chartCanvas) {
    var ctx = chartCanvas.getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                label: 'Blood Requests',
                data: [<?php echo isset($pending) ? $pending : 0; ?>, <?php echo isset($approved) ? $approved : 0; ?>, <?php echo isset($rejected) ? $rejected : 0; ?>],
                backgroundColor: ['#f59e0b', '#10b981', '#ef4444'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

var stockCanvas = document.getElementById('stockChart');
if (stockCanvas) {
    var ctx2 = stockCanvas.getContext('2d');

    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: <?php echo isset($blood_labels) ? json_encode($blood_labels) : '[]'; ?>,
            datasets: [{
                label: 'Blood Units',
                data: <?php echo isset($blood_data) ? json_encode($blood_data) : '[]'; ?>,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}
</script>

</body>
</html>