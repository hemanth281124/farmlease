<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'owner') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$success = false;

$stmt = $conn->prepare(
    "SELECT id, district, village FROM lands WHERE owner_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$lands = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $land_id = intval($_POST['land_id']);

    $check = $conn->prepare(
        "SELECT id FROM lands WHERE id = ? AND owner_id = ?"
    );
    $check->bind_param("ii", $land_id, $user_id);
    $check->execute();

    if ($check->get_result()->num_rows == 0) {
        $message = "Invalid land selection.";
    } elseif (!isset($_FILES['document']) ||
              $_FILES['document']['error'] != 0) {
        $message = "Please select a document.";
    } else {

        $file = $_FILES['document'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($extension, $allowed)) {
            $message = "Only PDF, JPG and PNG files are allowed.";
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $message = "File size must be below 5 MB.";
        } elseif ($file['size'] <= 0) {
            $message = "Invalid file.";
        } else {

            $folder = "uploads/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $new_name = uniqid("land_", true) . "." . $extension;
            $path = $folder . $new_name;

            if (move_uploaded_file($file['tmp_name'], $path)) {

                $stmt2 = $conn->prepare(
                    "INSERT INTO documents (land_id, file_name, file_path)
                     VALUES (?, ?, ?)"
                );

                $stmt2->bind_param("iss", $land_id, $file['name'], $path);

                if ($stmt2->execute()) {
                    $message = "Document uploaded successfully!";
                    $success = true;
                } else {
                    unlink($path);
                    $message = "Database error while saving document.";
                }

            } else {
                $message = "File upload failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Document | FarmLease</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f7f2;
    min-height: 100vh;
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
    max-width: 550px;
    width: 90%;
    margin: 45px auto;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
}

.icon {
    text-align: center;
    font-size: 45px;
    margin-bottom: 12px;
}

h1 {
    text-align: center;
    color: #176333;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin-bottom: 28px;
}

label {
    display: block;
    font-weight: bold;
    color: #333;
    margin-bottom: 9px;
}

select, input[type="file"] {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 23px;
    background: white;
}

select:focus {
    outline: none;
    border-color: #238044;
}

.info {
    background: #edf5ee;
    color: #176333;
    padding: 15px;
    border-radius: 8px;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 22px;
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
    padding: 13px;
    border-radius: 7px;
    text-align: center;
    margin-bottom: 20px;
    font-size: 14px;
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
    margin-top: 22px;
    color: #238044;
    text-decoration: none;
    font-weight: bold;
}

.footer {
    text-align: center;
    padding: 20px;
    color: #777;
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🌿 FarmLease</div>
    <a href="dashboard.php">Dashboard</a>
</nav>

<div class="container">

    <div class="icon">📄</div>

    <h1>Upload Land Document</h1>

    <p class="subtitle">
        Upload your agricultural land ownership documents securely.
    </p>

    <?php if ($message != "") { ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Select Your Land</label>

        <select name="land_id" required>
            <option value="">-- Select Land --</option>

            <?php while ($land = $lands->fetch_assoc()) { ?>
                <option value="<?php echo (int)$land['id']; ?>">
                    <?php echo htmlspecialchars(
                        $land['district'] . " - " . $land['village']
                    ); ?>
                </option>
            <?php } ?>

        </select>

        <label>Select Document</label>

        <input type="file" name="document"
               accept=".pdf,.jpg,.jpeg,.png" required>

        <div class="info">
            <b>Supported Formats:</b> PDF, JPG, JPEG, PNG<br>
            <b>Maximum File Size:</b> 5 MB<br>
            <b>Note:</b> Upload a valid document related to your land.
        </div>

        <button type="submit">📤 Upload Document</button>

    </form>

    <a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

<div class="footer">
    © 2026 FarmLease | Smart Agricultural Land Rental Platform
</div>

</body>
</html>