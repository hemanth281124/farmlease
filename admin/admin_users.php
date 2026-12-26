<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Delete user
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];

    if ($delete_id === (int)$_SESSION['user_id']) {
        $message = "You cannot delete your own admin account.";
    } else {
        $check = $conn->prepare(
            "SELECT
                (SELECT COUNT(*) FROM lands WHERE owner_id = ?) +
                (SELECT COUNT(*) FROM lease_requests WHERE farmer_id = ?)"
        );
        $check->bind_param("ii", $delete_id, $delete_id);
        $check->execute();
        $check->bind_result($related_count);
        $check->fetch();
        $check->close();

        if ($related_count > 0) {
            $message = "Cannot delete: this user has land or lease records.";
        } else {
            $stmt = $conn->prepare(
                "DELETE FROM users WHERE id = ? AND role != 'admin'"
            );
            $stmt->bind_param("i", $delete_id);
            $stmt->execute();

            $message = $stmt->affected_rows > 0
                ? "User deleted successfully."
                : "User not found or cannot be deleted.";

            $stmt->close();
        }
    }
}

$result = $conn->query(
    "SELECT id, name, phone, email, role FROM users ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - FarmLease</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Manage Users</h1>
    <p>Registered users in FarmLease.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>
            <td>
                <?php if ($row['role'] !== 'admin'): ?>
                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                    <input type="hidden" name="delete_id"
                           value="<?php echo (int)$row['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
                <?php else: ?>
                    Admin
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="admin_dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>