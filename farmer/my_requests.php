<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer') {
    header("Location: login.php");
    exit();
}

$farmer_id = $_SESSION['user_id'];

$sql = "SELECT
            lease_requests.id,
            lands.district,
            lands.village,
            lands.area,
            lands.price,
            lease_requests.duration,
            lease_requests.status,
            lease_requests.request_date
        FROM lease_requests
        JOIN lands ON lease_requests.land_id = lands.id
        WHERE lease_requests.farmer_id = ?
        ORDER BY lease_requests.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();

$result = $stmt->get_result();

$requests = [];
$pending = 0;
$approved = 0;
$rejected = 0;

while ($row = $result->fetch_assoc()) {
    $requests[] = $row;

    if ($row['status'] == 'Pending') $pending++;
    if ($row['status'] == 'Approved') $approved++;
    if ($row['status'] == 'Rejected') $rejected++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Lease Requests | FarmLease</title>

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

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
}

.stat-card h3 {
    color: #777;
    font-size: 14px;
    margin-bottom: 12px;
}

.stat-card p {
    color: #176333;
    font-size: 28px;
    font-weight: bold;
}

.table-box {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    overflow-x: auto;
}

.table-box h2 {
    color: #176333;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

th {
    background: #edf5ee;
    color: #176333;
}

tr:hover {
    background: #fafdfa;
}

.status {
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

.pending {
    background: #fff3cd;
    color: #856404;
}

.approved {
    background: #d8f3dc;
    color: #176333;
}

.rejected {
    background: #ffe0e0;
    color: #b42318;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #777;
}

.footer {
    text-align: center;
    padding: 25px;
    color: #777;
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
        <h1>📋 My Lease Requests</h1>
        <p>Track your agricultural land rental applications.</p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h3>Total Requests</h3>
            <p><?php echo count($requests); ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending</h3>
            <p><?php echo $pending; ?></p>
        </div>

        <div class="stat-card">
            <h3>Approved</h3>
            <p><?php echo $approved; ?></p>
        </div>

        <div class="stat-card">
            <h3>Rejected</h3>
            <p><?php echo $rejected; ?></p>
        </div>

    </div>

    <div class="table-box">

        <h2>Application History</h2>

        <?php if (count($requests) > 0) { ?>

        <table>

            <tr>
                <th>District</th>
                <th>Village</th>
                <th>Area</th>
                <th>Rent Price</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Request Date</th>
            </tr>

            <?php foreach ($requests as $row) { ?>

            <tr>

                <td><?php echo htmlspecialchars($row['district']); ?></td>

                <td><?php echo htmlspecialchars($row['village']); ?></td>

                <td><?php echo htmlspecialchars($row['area']); ?></td>

                <td>₹<?php echo number_format((float)$row['price'], 2); ?></td>

                <td><?php echo htmlspecialchars($row['duration']); ?></td>

                <td>
                    <span class="status <?php echo strtolower($row['status']); ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </span>
                </td>

                <td><?php echo htmlspecialchars($row['request_date']); ?></td>

            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

        <div class="empty">
            <h3>No Lease Requests Found!</h3>
            <p>Your submitted applications will appear here.</p>
        </div>

        <?php } ?>

    </div>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>