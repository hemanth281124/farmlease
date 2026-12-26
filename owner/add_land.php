<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'owner') {
    header("Location: login.php");
    exit();
}

$message = "";
$success = false;

if (isset($_POST['add_land'])) {

    $district = trim($_POST['district']);
    $village = trim($_POST['village']);
    $area = trim($_POST['area']);
    $price = $_POST['price'];

    $owner_id = $_SESSION['user_id'];

    $sql = "INSERT INTO lands (owner_id, district, village, area, price)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssd", $owner_id, $district, $village, $area, $price);

    if ($stmt->execute()) {
        $message = "Land Added Successfully!";
        $success = true;
    } else {
        $message = "Error adding land: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Land | FarmLease</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #f3f7f2;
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
    background: #ffffff22;
    padding: 10px 16px;
    border-radius: 7px;
}

.container {
    width: 90%;
    max-width: 550px;
    margin: 45px auto;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
}

h1 {
    color: #176333;
    text-align: center;
    margin-bottom: 10px;
}

.subtitle {
    color: #777;
    text-align: center;
    margin-bottom: 25px;
    font-size: 14px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #238044;
}

button {
    width: 100%;
    padding: 14px;
    background: #238044;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #176333;
}

.message {
    text-align: center;
    margin-bottom: 20px;
    padding: 12px;
    border-radius: 7px;
}

.success {
    background: #e5f7e9;
    color: #176333;
}

.error {
    background: #ffe8e8;
    color: #b42318;
}

.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #238044;
    text-decoration: none;
    font-weight: bold;
}

.footer {
    text-align: center;
    color: #777;
    padding: 20px;
}

</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🌿 FarmLease</div>
    <a href="dashboard.php">Dashboard</a>
</nav>

<div class="container">

    <h1>🌾 Add Agricultural Land</h1>
    <p class="subtitle">Register your land and make it available for farmers.</p>

    <?php if ($message != "") { ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>District</label>
        <input type="text" name="district"
               placeholder="Enter district name" required>

        <label>Village</label>
        <input type="text" name="village"
               placeholder="Enter village name" required>

        <label>Land Area</label>
        <input type="text" name="area"
               placeholder="Example: 2 Acres" required>

        <label>Rent Price (₹)</label>
        <input type="number" name="price"
               placeholder="Enter rent amount"
               min="1" step="0.01" required>

        <button type="submit" name="add_land">
            + Add Land
        </button>

    </form>

    <a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>