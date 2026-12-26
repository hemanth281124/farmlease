
<?php
session_start();

require_once __DIR__ . "/config/db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])) {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plain_password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($name === '' || $phone === '' || $plain_password === '') {
        $message = "Please fill in all required fields.";

    } elseif (!in_array($role, ['owner', 'farmer'], true)) {
        $message = "Invalid account type.";

    } elseif (strlen($plain_password) < 6) {
        $message = "Password must contain at least 6 characters.";

    } else {

        // Check whether phone number already exists
        $check = $conn->prepare(
            "SELECT id FROM users WHERE phone = ?"
        );

        $check->bind_param("s", $phone);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {
            $message = "Phone number already registered.";

        } else {

            $password = password_hash(
                $plain_password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users (name, phone, email, password, role)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if ($stmt) {

                $stmt->bind_param(
                    "sssss",
                    $name,
                    $phone,
                    $email,
                    $password,
                    $role
                );

                if ($stmt->execute()) {
                    $message = "Registration Successful! You can now login.";
                    $success = true;
                } else {
                    $message = "Registration Failed. Please try again.";
                }

                $stmt->close();

            } else {
                $message = "Database query error.";
            }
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
<title>FarmLease | Register</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
    background: linear-gradient(rgba(10,35,15,.65), rgba(10,35,15,.65)),
    url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1600')
    center/cover no-repeat;
}

.container {
    width: 100%;
    max-width: 430px;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,.25);
}

.logo {
    text-align: center;
    color: #238044;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 10px;
}

h2 {
    text-align: center;
    color: #26352a;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 7px;
    color: #333;
    font-weight: bold;
    font-size: 14px;
}

input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
}

input:focus, select:focus {
    border-color: #238044;
}

button {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 8px;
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
    text-align: center;
    margin-bottom: 18px;
    font-size: 14px;
}

.login-link {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
    color: #555;
}

.login-link a {
    color: #238044;
    font-weight: bold;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">🌿 FarmLease</div>

    <h2>Create Account</h2>
    <p class="subtitle">Join our agricultural land rental platform</p>

    <?php if ($message != "") { ?>
        <p class="message" style="color:<?php echo $success ? 'green' : 'red'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="name"
               placeholder="Enter your name" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter phone number" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter email">

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Create password" required>

        <label>Account Type</label>
        <select name="role" required>
            <option value="owner">Land Owner</option>
            <option value="farmer">Farmer</option>
        </select>

        <button type="submit" name="register">Create Account</button>

    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
