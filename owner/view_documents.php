<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'owner') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT d.id, d.file_name, d.file_path,
               l.district, l.village
        FROM documents d
        JOIN lands l ON d.land_id = l.id
        WHERE l.owner_id = ?
        ORDER BY d.uploaded_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$documents = [];

while ($row = $result->fetch_assoc()) {
    $documents[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Documents | FarmLease</title>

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
    max-width: 1050px;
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

.document-count {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
}

.document-count h3 {
    color: #176333;
    font-size: 16px;
}

.document-count p {
    color: #777;
    margin-top: 8px;
}

.table-box {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th, td {
    padding: 15px;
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

.file-name {
    font-weight: bold;
    color: #333;
}

.view-btn {
    display: inline-block;
    background: #238044;
    color: white;
    padding: 9px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
}

.view-btn:hover {
    background: #176333;
}

.empty {
    text-align: center;
    padding: 40px 15px;
    color: #777;
}

.empty .icon {
    font-size: 45px;
    margin-bottom: 15px;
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
    <a href="dashboard.php">Dashboard</a>
</nav>

<div class="container">

    <div class="heading">
        <h1>📁 My Uploaded Documents</h1>
        <p>View and access your agricultural land documents.</p>
    </div>

    <div class="document-count">
        <h3>Total Uploaded Documents</h3>
        <p><?php echo count($documents); ?> documents available</p>
    </div>

    <div class="table-box">

        <?php if (count($documents) > 0) { ?>

        <table>

            <tr>
                <th>District</th>
                <th>Village</th>
                <th>Document Name</th>
                <th>Action</th>
            </tr>

            <?php foreach ($documents as $row) { ?>

            <tr>

                <td><?php echo htmlspecialchars($row['district']); ?></td>

                <td><?php echo htmlspecialchars($row['village']); ?></td>

                <td class="file-name">
                    📄 <?php echo htmlspecialchars($row['file_name']); ?>
                </td>

                <td>
                    <a class="view-btn"
                       href="<?php echo htmlspecialchars($row['file_path']); ?>"
                       target="_blank" rel="noopener noreferrer">
                        View Document
                    </a>
                </td>

            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

        <div class="empty">
            <div class="icon">📂</div>
            <h3>No Documents Found</h3>
            <p>Your uploaded land documents will appear here.</p>
        </div>

        <?php } ?>

    </div>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>