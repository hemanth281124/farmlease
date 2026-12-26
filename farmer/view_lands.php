<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

$district = trim($_GET['district'] ?? '');
$village = trim($_GET['village'] ?? '');

$sql = "SELECT l.id, l.district, l.village, l.area,
               l.price, u.name AS owner_name, u.phone AS owner_phone
        FROM lands l
        JOIN users u ON l.owner_id = u.id
        WHERE 1=1";

$params = [];
$types = "";

if ($district != "") {
    $sql .= " AND l.district LIKE ?";
    $params[] = "%$district%";
    $types .= "s";
}

if ($village != "") {
    $sql .= " AND l.village LIKE ?";
    $params[] = "%$village%";
    $types .= "s";
}

$sql .= " ORDER BY l.id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Lands | FarmLease</title>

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
    background: #ffffff22;
    padding: 10px 16px;
    border-radius: 7px;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    color: #176333;
    margin-bottom: 10px;
}

.heading p {
    color: #777;
}

.search-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,.06);
    margin-bottom: 30px;
}

.search-box h3 {
    margin-bottom: 18px;
}

.search-form {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.search-form input {
    flex: 1;
    min-width: 180px;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
}

.search-form button {
    padding: 12px 22px;
    background: #238044;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.clear {
    padding: 12px 18px;
    background: #eee;
    color: #333;
    text-decoration: none;
    border-radius: 7px;
}

.land-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 22px;
}

.land-card {
    background: white;
    border-radius: 13px;
    padding: 24px;
    box-shadow: 0 4px 15px rgba(0,0,0,.06);
    transition: .3s;
}

.land-card:hover {
    transform: translateY(-5px);
}

.land-icon {
    font-size: 38px;
    margin-bottom: 15px;
}

.land-card h2 {
    color: #176333;
    font-size: 21px;
    margin-bottom: 15px;
}

.details {
    line-height: 2;
    color: #555;
    font-size: 14px;
}

.price {
    color: #176333;
    font-size: 22px;
    font-weight: bold;
    margin: 17px 0;
}

.owner {
    background: #f3f7f2;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 18px;
    line-height: 1.8;
    font-size: 14px;
}

.request-btn {
    display: block;
    text-align: center;
    background: #238044;
    color: white;
    padding: 12px;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}

.request-btn:hover {
    background: #176333;
}

.empty {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    color: #777;
    grid-column: 1 / -1;
}

.footer {
    text-align: center;
    padding: 25px;
    color: #777;
    margin-top: 30px;
}

@media(max-width: 600px) {
    .navbar {
        padding: 15px 5%;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🌿 FarmLease</div>
    <a href="farmer_dashboard.php">Dashboard</a>
</nav>

<div class="container">

    <div class="heading">
        <h1>Available Agricultural Lands 🌾</h1>
        <p>Explore agricultural lands and find the right place for farming.</p>
    </div>

    <div class="search-box">
        <h3>🔍 Search Land</h3>

        <form method="GET" class="search-form">

            <input type="text" name="district"
                placeholder="Enter District"
                value="<?php echo htmlspecialchars($district); ?>">

            <input type="text" name="village"
                placeholder="Enter Village"
                value="<?php echo htmlspecialchars($village); ?>">

            <button type="submit">Search</button>

            <a href="view_lands.php" class="clear">Clear</a>

        </form>
    </div>

    <div class="land-grid">

    <?php if ($result->num_rows > 0) { ?>

        <?php while ($land = $result->fetch_assoc()) { ?>

        <div class="land-card">

            <div class="land-icon">🌾</div>

            <h2>
                <?php echo htmlspecialchars($land['village']); ?>
            </h2>

            <div class="details">
                <p><b>District:</b>
                    <?php echo htmlspecialchars($land['district']); ?>
                </p>

                <p><b>Area:</b>
                    <?php echo htmlspecialchars($land['area']); ?>
                </p>
            </div>

            <div class="price">
                ₹<?php echo number_format((float)$land['price'], 2); ?>
            </div>

            <div class="owner">
                <b>👤 Land Owner</b><br>
                <?php echo htmlspecialchars($land['owner_name']); ?><br>
                📞 <?php echo htmlspecialchars($land['owner_phone']); ?>
            </div>

            <a class="request-btn"
               href="request_lease.php?land_id=<?php echo (int)$land['id']; ?>">
                Request Lease
            </a>

        </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">
            <h3>No Lands Found!</h3>
            <p>Try searching with another district or village.</p>
        </div>

    <?php } ?>

    </div>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>