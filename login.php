
<?php
session_start();

require_once __DIR__ . "/config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT id, name, phone, password, role FROM users WHERE phone = ?"
    );

    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }

    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        $password_ok = password_verify(
            $password,
            $user['password']
        ) || hash_equals(
            (string)$user['password'],
            (string)$password
        );

        if ($password_ok) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = strtolower(trim($user['role']));

            $role = $_SESSION['role'];

            if ($role === 'admin') {
                header("Location: admin/admin_dashboard.php");
            } elseif ($role === 'farmer') {
                header("Location: farmer/farmer_dashboard.php");
            } elseif ($role === 'owner') {
                header("Location: owner/dashboard.php");
            } else {
                $message = "Invalid user role.";
            }

            if ($message === "") {
                exit();
            }

        } else {
            $message = "Incorrect password.";
        }

    } else {
        $message = "Phone number not found.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmLease - Login</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background:
    linear-gradient(rgba(5,40,23,.72),rgba(5,40,23,.72)),
    url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80");
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-card {
    background: #ffffff;
    width: 100%;
    max-width: 430px;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0,0,0,.25);
}

.logo {
    text-align: center;
    color: #176b45;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 10px;
}

h1 {
    text-align: center;
    color: #174d32;
    font-size: 27px;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 28px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #31533c;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 14px;
    margin-bottom: 20px;
    border: 1px solid #ccd8ce;
    border-radius: 8px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #176b45;
    box-shadow: 0 0 5px rgba(23,107,69,.2);
}

button {
    width: 100%;
    padding: 14px;
    background: #176b45;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #10472e;
}

.error {
    background: #ffe8e8;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
    text-align: center;
}

.back {
    display: block;
    text-align: center;
    margin-top: 24px;
    color: #176b45;
    text-decoration: none;
    font-weight: bold;
}

.back:hover {
    text-decoration: underline;
}

.forgot {
    text-align: right;
    margin-top: -8px;
    margin-bottom: 20px;
}

.forgot a {
    color: #176b45;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="login-card">

    <div class="logo">🌿 FarmLease</div>

    <h1>Welcome Back!</h1>

    <p class="subtitle">
        Login to your agricultural land account
    </p>

    <?php if ($message != "") { ?>
        <div class="error">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST" action="login.php">

        <label>Phone Number</label>
        <input type="text" name="phone"
               placeholder="Enter your phone number" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Enter your password" required>

        <div class="forgot">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>

        <button type="submit">Login →</button>

    </form>

    <a class="back" href="index.php">← Back to Home</a>

</div>

</body>
</html>
