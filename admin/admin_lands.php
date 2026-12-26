<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Delete land listing
if (isset($_GET['delete'])) {

    $land_id = (int) $_GET['delete'];

    // Check for existing lease requests
    $check = $conn->prepare(
        "SELECT id FROM lease_requests WHERE land_id = ? LIMIT 1"
    );
    $check->bind_param("i", $land_id);
    $check->execute();
    $existing = $check->get_result();

    if ($existing->num_rows > 0) {
        $message = "Cannot delete: this land has lease requests.";
    } else {
        $stmt = $conn->prepare("DELETE FROM lands WHERE id = ?");
        $stmt->bind_param("i", $land_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Land listing deleted successfully.";
        } else {
            $message = "Land could not be deleted.";
        }
        $stmt->close();
    }

    $check->close();
}

// Fetch all land listings
$sql = "SELECT lands.*, users.name AS owner_name,
        users.phone AS owner_phone
        FROM lands
        LEFT JOIN users ON lands.owner_id = users.id
        ORDER BY lands.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmLease - Manage Lands</title>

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
    color: white;
    text-decoration: none;
    background: #d9534f;
    padding: 10px 18px;
    border-radius: 6px;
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

.message {
    background: #e0f3e5;
    color: #176b45;
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 20px;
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
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #174d2b;
    color: white;
    padding: 15px;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f5faf5;
}

.delete {
    background: #d9534f;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
    text-decoration: none;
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

    <h1>Manage Land Listings</h1>
    <p class="subtitle">View and manage all registered agricultural lands.</p>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Owner</th>
                <th>Phone</th>
                <th>District</th>
                <th>Village</th>
                <th>Area</th>
                <th>Price (₹)</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($land = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo (int)$land['id']; ?></td>
                        <td><?php echo htmlspecialchars($land['owner_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($land['owner_phone'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($land['district']); ?></td>
                        <td><?php echo htmlspecialchars($land['village']); ?></td>
                        <td><?php echo htmlspecialchars($land['area']); ?></td>
                        <td>₹<?php echo number_format((float)$land['price'], 2); ?></td>
                        <td>
                            <a class="delete"
                               href="admin_lands.php?delete=<?php echo (int)$land['id']; ?>"
                               onclick="return confirm('Delete this land listing?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            <?php } else { ?>
                <tr>
                    <td colspan="8">No land listings found.</td>
                </tr>
            <?php } ?>

        </table>
    </div>

    <a class="back" href="admin_dashboard.php">
        ← Back to Admin Dashboard
    </a>

</div>

<footer>
    © 2026 FarmLease | Land Management
</footer>

</body>
</html>