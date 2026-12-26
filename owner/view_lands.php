
<?php
session_start();

require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT l.*, u.name AS owner_name
        FROM lands l
        JOIN users u ON l.owner_id = u.id
        ORDER BY l.id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Database error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Lands | FarmLease</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f3f7f2;
    color: #26352a;
}

.navbar {
    background: #176333;
    color: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
}

.navbar a {
    color: white;
    text-decoration: none;
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
}

h1 {
    color: #176333;
    margin-bottom: 25px;
}

.land-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}

.land-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

.land-card h3 {
    color: #176333;
    margin-top: 0;
}

.land-card p {
    line-height: 1.7;
    color: #555;
}

.back {
    display: inline-block;
    margin-top: 25px;
    background: #238044;
    color: white;
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
}

.empty {
    background: white;
    padding: 25px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="navbar">
    <strong>🌿 FarmLease</strong>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

    <h1>🏡 Available Agricultural Lands</h1>

    <?php if ($result->num_rows > 0) { ?>

        <div class="land-grid">

        <?php while ($land = $result->fetch_assoc()) { ?>

            <div class="land-card">

                <h3>🌾 <?php echo htmlspecialchars($land['village']); ?></h3>

                <p>
                    <strong>District:</strong>
                    <?php echo htmlspecialchars($land['district']); ?>
                </p>

                <p>
                    <strong>Area:</strong>
                    <?php echo htmlspecialchars($land['area']); ?> Acres
                </p>

                <p>
                    <strong>Price:</strong>
                    ₹<?php echo number_format((float)$land['price']); ?>
                </p>

                <p>
                    <strong>Owner:</strong>
                    <?php echo htmlspecialchars($land['owner_name']); ?>
                </p>

            </div>

        <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty">
            No agricultural lands available currently.
        </div>

    <?php } ?>

    <a class="back" href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>
