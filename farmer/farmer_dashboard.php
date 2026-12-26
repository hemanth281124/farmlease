<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmLease | Farmer Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f7f2;
    color: #26352a;
}

.navbar {
    background: #176333;
    color: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

.navbar a {
    color: white;
    text-decoration: none;
    background: #e75b4b;
    padding: 10px 18px;
    border-radius: 7px;
}

.container {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 20px;
}

.welcome {
    background: linear-gradient(120deg, #176333, #56a76b);
    color: white;
    padding: 35px;
    border-radius: 15px;
    margin-bottom: 35px;
}

.welcome h1 {
    margin-bottom: 12px;
    font-size: 30px;
}

.welcome p {
    line-height: 1.6;
}

.section-title {
    margin-bottom: 20px;
    font-size: 22px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 28px;
    border-radius: 13px;
    box-shadow: 0 4px 15px rgba(0,0,0,.07);
    transition: .3s;
}

.card:hover {
    transform: translateY(-5px);
}

.emoji {
    font-size: 38px;
    margin-bottom: 15px;
}

.card h3 {
    margin-bottom: 10px;
    color: #176333;
}

.card p {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.card a {
    display: inline-block;
    background: #238044;
    color: white;
    padding: 11px 17px;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.card a:hover {
    background: #176333;
}

.footer {
    text-align: center;
    padding: 25px;
    color: #777;
    margin-top: 40px;
}

@media(max-width: 600px) {
    .navbar {
        padding: 15px 5%;
    }
    .welcome h1 {
        font-size: 24px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🌿 FarmLease</div>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h1>
        <p>Find suitable agricultural land and manage your rental requests easily.</p>
    </div>

    <h2 class="section-title">Farmer Dashboard</h2>

    <div class="cards">

        <div class="card">
            <div class="emoji">🌾</div>
            <h3>Find Agricultural Land</h3>
            <p>Explore available agricultural lands and find the right place for farming.</p>
            <a href="view_lands.php">Explore Lands</a>
        </div>

        <div class="card">
            <div class="emoji">📋</div>
            <h3>My Lease Requests</h3>
            <p>Check your lease applications and view their current status.</p>
            <a href="my_requests.php">View Requests</a>
        </div>

    </div>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>