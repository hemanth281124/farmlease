<?php
session_start();
require_once "../config/db.php";

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all lease requests
$sql = "SELECT
            lr.id AS request_id,
            lr.duration,
            lr.status,
            lr.request_date,
            farmer.name AS farmer_name,
            farmer.phone AS farmer_phone,
            owner.name AS owner_name,
            l.district,
            l.village,
            l.area,
            l.price
        FROM lease_requests lr
        JOIN users farmer ON lr.farmer_id = farmer.id
        JOIN lands l ON lr.land_id = l.id
        JOIN users owner ON l.owner_id = owner.id
        ORDER BY lr.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmLease - Admin Requests</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f1f5f1;
}

.navbar {
    background: #174d2b;
    color: white;
    padding: 20px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar a {
    background: #d9534f;
    color: white;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
}

.container {
    padding: 35px;
}

h1 {
    color: #174d2b;
}

.subtitle {
    color: #666;
    margin-bottom: 25px;
}

.table-box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    overflow-x: auto;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}

table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
}

th {
    background: #174d2b;
    color: white;
    padding: 14px;
    text-align: left;
}

td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f5faf5;
}

.status {
    padding: 6px 12px;
    border-radius: 15px;
    font-weight: bold;
    text-transform: capitalize;
}

.pending {
    background: #fff0c2;
    color: #946200;
}

.approved {
    background: #d9f5df;
    color: #176b45;
}

.rejected {
    background: #ffe0e0;
    color: #b42318;
}

.back {
    display: inline-block;
    margin-top: 25px;
    color: #176b45;
    text-decoration: none;
    font-weight: bold;
}

footer {
    text-align: center;
    padding: 25px;
    color: #777;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>🌾 FarmLease Admin</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <h1>Manage Lease Requests</h1>
    <p class="subtitle">
        Monitor all farmer lease requests and their current status.
    </p>

    <div class="table-box">

        <table>
            <tr>
                <th>Request ID</th>
                <th>Farmer</th>
                <th>Farmer Phone</th>
                <th>Land Owner</th>
                <th>Location</th>
                <th>Area</th>
                <th>Price (₹)</th>
                <th>Duration</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($request = $result->fetch_assoc()) { ?>

                    <?php
                    $status = strtolower($request['status']);
                    $status_class = in_array($status, ['pending', 'approved', 'rejected'])
                        ? $status : 'pending';
                    ?>

                    <tr>
                        <td><?php echo (int)$request['request_id']; ?></td>

                        <td><?php echo htmlspecialchars($request['farmer_name']); ?></td>

                        <td><?php echo htmlspecialchars($request['farmer_phone']); ?></td>

                        <td><?php echo htmlspecialchars($request['owner_name']); ?></td>

                        <td>
                            <?php echo htmlspecialchars($request['district']); ?>,
                            <?php echo htmlspecialchars($request['village']); ?>
                        </td>

                        <td><?php echo htmlspecialchars($request['area']); ?></td>

                        <td>₹<?php echo number_format((float)$request['price'], 2); ?></td>

                        <td><?php echo htmlspecialchars($request['duration']); ?></td>

                        <td><?php echo htmlspecialchars($request['request_date']); ?></td>

                        <td>
                            <span class="status <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($request['status']); ?>
                            </span>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="10">No lease requests found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a class="back" href="admin_dashboard.php">
        ← Back to Admin Dashboard
    </a>

</div>

<footer>
    © 2026 FarmLease | Admin Request Management
</footer>

</body>
</html>