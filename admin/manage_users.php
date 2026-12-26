<?php
session_start();
require_once "../config/db.php";

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Delete user
if (isset($_GET['delete'])) {

    $delete_id = (int) $_GET['delete'];

    // Prevent admin from deleting their own account
    if ($delete_id === (int)$_SESSION['user_id']) {
        $message = "You cannot delete your own admin account.";
    } else {

        $stmt = $conn->prepare(
            "DELETE FROM users WHERE id = ? AND role != 'admin'"
        );

        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "User deleted successfully.";
        } else {
            $message = "User could not be deleted.";
        }

        $stmt->close();
    }
}

// Fetch users
$result = $conn->query(
    "SELECT id, name, phone, email, role FROM users ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FarmLease - Manage Users</title>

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
    margin-bottom: 8px;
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
    min-width: 650px;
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

.role {
    padding: 6px 12px;
    border-radius: 15px;
    background: #e1f2e5;
    color: #176b45;
    font-weight: bold;
    text-transform: capitalize;
}

.delete {
    background: #d9534f;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
    text-decoration: none;
}

.delete:hover {
    background: #b52b27;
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

    <h1>Manage Users</h1>
    <p class="subtitle">View and manage registered FarmLease users.</p>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="table-box">

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($user = $result->fetch_assoc()) { ?>

                    <tr>
                        <td><?php echo $user['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($user['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['phone']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['email'] ?? ''); ?>
                        </td>

                        <td>
                            <span class="role">
                                <?php echo htmlspecialchars($user['role']); ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($user['role'] !== 'admin') { ?>
                                <a class="delete"
                                   href="manage_users.php?delete=<?php echo (int)$user['id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                    Delete
                                </a>
                            <?php } else { ?>
                                Admin
                            <?php } ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No users found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a class="back" href="admin_dashboard.php">
        ← Back to Admin Dashboard
    </a>

</div>

<footer>
    © 2026 FarmLease | User Management
</footer>

</body>
</html>