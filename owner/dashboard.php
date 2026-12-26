
<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$name = $_SESSION['name'] ?? 'Owner';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmLease | Owner Dashboard</title>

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
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    box-shadow: 0 4px 15px rgba(0,0,0,.07);
    transition: .3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card .emoji {
    font-size: 35px;
    margin-bottom: 15px;
}

.card h3 {
    margin-bottom: 10px;
    color: #176333;
}

.card p {
    color: #777;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 20px;
}

.card a {
    display: inline-block;
    background: #238044;
    color: white;
    padding: 10px 15px;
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
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h1>
        <p>Manage your agricultural land, lease requests and documents from one place.</p>
    </div>

    <h2 class="section-title">Owner Dashboard</h2>

    <div class="cards">

        <div class="card">
            <div class="emoji">🌾</div>
            <h3>Add Land</h3>
            <p>Register your agricultural land and make it available for farmers.</p>
            <a href="add_land.php">Add Land</a>
        </div>

        <div class="card">
            <div class="emoji">🏡</div>
            <h3>Available Lands</h3>
            <p>View the agricultural lands listed on the platform.</p>
            <a href="view_lands.php">View Lands</a>
        </div>

        <div class="card">
            <div class="emoji">📋</div>
            <h3>Lease Requests</h3>
            <p>Check farmer requests and accept or reject applications.</p>
            <a href="manage_requests.php">Manage Requests</a>
        </div>

        <div class="card">
            <div class="emoji">📤</div>
            <h3>Upload Documents</h3>
            <p>Upload documents related to your registered agricultural land.</p>
            <a href="upload_document.php">Upload Document</a>
        </div>

        <div class="card">
            <div class="emoji">📁</div>
            <h3>View Documents</h3>
            <p>Access your previously uploaded land documents.</p>
            <a href="view_documents.php">View Documents</a>
        </div>

    </div>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>
