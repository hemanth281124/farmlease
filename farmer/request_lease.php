
<?php
session_start();

require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'farmer') {
    die("Only farmers can request land.");
}

$message = "";
$success = false;

$land_id = isset($_GET['land_id'])
    ? (int)$_GET['land_id']
    : (int)($_POST['land_id'] ?? 0);

// Fetch land details
$stmt = $conn->prepare(
    "SELECT l.*, u.name AS owner_name
     FROM lands l
     JOIN users u ON l.owner_id = u.id
     WHERE l.id = ?"
);

$stmt->bind_param("i", $land_id);
$stmt->execute();

$result = $stmt->get_result();
$land = $result->fetch_assoc();
$stmt->close();

if (!$land) {
    die("Land not found. Please go back and select an available land.");
}

// Submit lease request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {

    $farmer_id = (int)$_SESSION['user_id'];
    $duration = $_POST['duration'] ?? '';

    $allowed_durations = [
        "3 Months",
        "6 Months",
        "1 Year",
        "2 Years"
    ];

    if (!in_array($duration, $allowed_durations, true)) {

        $message = "Please select a valid lease duration.";

    } else {

        // Prevent duplicate requests for the same land
        $check = $conn->prepare(
            "SELECT id FROM lease_requests
             WHERE land_id = ? AND farmer_id = ?"
        );

        $check->bind_param("ii", $land_id, $farmer_id);
        $check->execute();

        $existing = $check->get_result();

        if ($existing->num_rows > 0) {

            $message = "You have already requested this land.";

        } else {

            $insert = $conn->prepare(
                "INSERT INTO lease_requests
                 (land_id, farmer_id, duration)
                 VALUES (?, ?, ?)"
            );

            $insert->bind_param(
                "iis",
                $land_id,
                $farmer_id,
                $duration
            );

            if ($insert->execute()) {
                $message = "Lease Request Sent Successfully!";
                $success = true;
            } else {
                $message = "Request failed. Please try again.";
            }

            $insert->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Request Lease - FarmLease</title>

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
    font-size: 23px;
    font-weight: bold;
}

.container {
    max-width: 650px;
    margin: 45px auto;
    padding: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
}

h1 {
    color: #176333;
    margin-bottom: 25px;
    font-size: 25px;
}

.land-details {
    background: #f0f7f0;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.land-details p {
    margin-bottom: 13px;
    line-height: 1.5;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 10px;
}

select {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 7px;
    margin-bottom: 20px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 7px;
    background: #238044;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #176333;
}

.message {
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 7px;
    background: #e7f6e9;
    color: #176333;
}

.error {
    background: #ffe8e8;
    color: #b42318;
}

.back {
    display: inline-block;
    margin-top: 20px;
    color: #176333;
    text-decoration: none;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="navbar">
    🌿 FarmLease
</div>

<div class="container">

<div class="card">

    <h1>Request Agricultural Land</h1>

    <?php if ($message !== "") { ?>
        <div class="message <?php echo $success ? '' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="land-details">

        <h3>🌾 Selected Land Details</h3>

        <br>

        <p>
            <strong>District:</strong>
            <?php echo htmlspecialchars($land['district']); ?>
        </p>

        <p>
            <strong>Village:</strong>
            <?php echo htmlspecialchars($land['village']); ?>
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
            <strong>Land Owner:</strong>
            <?php echo htmlspecialchars($land['owner_name']); ?>
        </p>

    </div>

    <?php if (!$success) { ?>

    <form method="POST" action="request_lease.php?land_id=<?php echo $land_id; ?>">

        <input type="hidden" name="land_id"
               value="<?php echo $land_id; ?>">

        <label>Lease Duration:</label>

        <select name="duration" required>

            <option value="">Select Duration</option>
            <option value="3 Months">3 Months</option>
            <option value="6 Months">6 Months</option>
            <option value="1 Year">1 Year</option>
            <option value="2 Years">2 Years</option>

        </select>

        <button type="submit" name="submit">
            Send Lease Request
        </button>

    </form>

    <?php } ?>

    <a class="back" href="farmer_dashboard.php">
        ← Back to Dashboard
    </a>

</div>

</div>

</body>
</html>
