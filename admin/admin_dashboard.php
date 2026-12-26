
<?php
session_start();

require_once __DIR__ . "/../config/db.php";

// Admin login check
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    strtolower(trim($_SESSION['role'])) !== 'admin'
) {
    header("Location: ../login.php");
    exit();
}

// Dashboard statistics
$total_users = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];

$total_lands = $conn->query(
    "SELECT COUNT(*) AS total FROM lands"
)->fetch_assoc()['total'];

$total_requests = $conn->query(
    "SELECT COUNT(*) AS total FROM lease_requests"
)->fetch_assoc()['total'];

$pending_requests = $conn->query(
    "SELECT COUNT(*) AS total FROM lease_requests WHERE status='Pending'"
)->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FarmLease - Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f1f5f1;
}

.navbar {
    background: #174d2b;
    color: white;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar a {
    color: white;
    text-decoration: none;
    background: #d9534f;
    padding: 10px 18px;
    border-radius: 6px;
}

.container {
    padding: 35px;
}

h1, .section-title {
    color: #174d2b;
}

.subtitle {
    color: #666;
    margin: 10px 0 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
    border-left: 5px solid #26834a;
}

.card h3 {
    color: #555;
    font-size: 16px;
    margin-bottom: 15px;
}

.card p {
    font-size: 32px;
    font-weight: bold;
    color: #174d2b;
}

.section-title {
    margin: 40px 0 20px;
}

.menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.menu a {
    background: white;
    padding: 25px;
    text-align: center;
    text-decoration: none;
    color: #174d2b;
    font-weight: bold;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,.07);
    transition: .3s;
}

.menu a:hover {
    background: #174d2b;
    color: white;
    transform: translateY(-4px);
}

footer {
    text-align: center;
    padding: 25px;
    color: #777;
    margin-top: 40px;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>🌾 FarmLease Admin</h2>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

    <h1>Welcome, Admin!</h1>

    <p class="subtitle">
        Manage and monitor the FarmLease platform.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total Users</h3>
            <p><?php echo $total_users; ?></p>
        </div>

        <div class="card">
            <h3>Total Land Listings</h3>
            <p><?php echo $total_lands; ?></p>
        </div>

        <div class="card">
            <h3>Total Lease Requests</h3>
            <p><?php echo $total_requests; ?></p>
        </div>

        <div class="card">
            <h3>Pending Requests</h3>
            <p><?php echo $pending_requests; ?></p>
        </div>

    </div>

    <h2 class="section-title">Admin Management</h2>

    <div class="menu">

        <a href="admin_users.php">👥 Manage Users</a>

        <a href="admin_lands.php">🌱 Manage Land Listings</a>

        <a href="admin_requests.php">📋 Manage Lease Requests</a>

    </div>

</div>

<footer>
    © 2026 FarmLease | Admin Panel
</footer>

</body>
</html>
