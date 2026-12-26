<?php
session_start();
require_once "db.php";

$message = "";
$step = $_SESSION['reset_step'] ?? 1;

// Step 1: Generate OTP
if (isset($_POST['send_otp'])) {

    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();

    if ($stmt->get_result()->num_rows == 1) {

        $otp = (string) random_int(100000, 999999);

        $_SESSION['reset_phone'] = $phone;
        $_SESSION['reset_otp'] = password_hash($otp, PASSWORD_DEFAULT);
        $_SESSION['otp_expiry'] = time() + 300;
        $_SESSION['otp_attempts'] = 0;
        $_SESSION['reset_step'] = 2;

        $message = "Demo OTP: " . $otp;

    } else {
        $message = "Phone number not registered.";
    }
}

// Step 2: Verify OTP
if (isset($_POST['verify_otp'])) {

    $entered_otp = trim($_POST['otp']);

    if (time() > ($_SESSION['otp_expiry'] ?? 0)) {
        $message = "OTP expired. Please start again.";
        unset($_SESSION['reset_otp']);
        $_SESSION['reset_step'] = 1;

    } elseif (($_SESSION['otp_attempts'] ?? 0) >= 5) {
        $message = "Too many attempts. Please start again.";
        unset($_SESSION['reset_otp']);
        $_SESSION['reset_step'] = 1;

    } elseif (password_verify($entered_otp, $_SESSION['reset_otp'] ?? '')) {

        $_SESSION['reset_step'] = 3;
        $_SESSION['otp_verified'] = true;

    } else {
        $_SESSION['otp_attempts']++;
        $message = "Incorrect OTP. Try again.";
    }
}

// Step 3: Update Password
if (isset($_POST['change_password'])) {

    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($_SESSION['otp_verified'])) {
        $message = "Please verify OTP first.";

    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";

    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $phone = $_SESSION['reset_phone'];

        $stmt = $conn->prepare(
            "UPDATE users SET password = ? WHERE phone = ?"
        );

        $stmt->bind_param("ss", $hashed, $phone);

        if ($stmt->execute() && $stmt->affected_rows === 1) {

            unset(
                $_SESSION['reset_phone'],
                $_SESSION['reset_otp'],
                $_SESSION['otp_expiry'],
                $_SESSION['otp_attempts'],
                $_SESSION['otp_verified'],
                $_SESSION['reset_step']
            );

            header("Location: login.php?reset=success");
            exit();

        } else {
            $message = "Unable to update password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | FarmLease</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background:
    linear-gradient(rgba(0,35,18,.65), rgba(0,35,18,.65)),
    url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1600")
    center/cover no-repeat;
}

.container {
    width: 100%;
    max-width: 430px;
    background: white;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,.2);
}

.logo {
    text-align: center;
    color: #238044;
    font-size: 27px;
    font-weight: bold;
    margin-bottom: 20px;
}

h2 {
    text-align: center;
    color: #26352a;
}

.subtitle {
    text-align: center;
    color: #777;
    font-size: 14px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 18px;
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
    padding: 12px;
    border-radius: 7px;
    text-align: center;
    font-size: 14px;
    margin-bottom: 18px;
    background: #edf5ee;
    color: #176333;
    overflow-wrap: anywhere;
}

.demo-note {
    background: #fff3cd;
    color: #856404;
    padding: 12px;
    border-radius: 7px;
    font-size: 13px;
    margin-bottom: 18px;
    text-align: center;
}

a {
    color: #238044;
    text-decoration: none;
    font-weight: bold;
}

.back {
    text-align: center;
    margin-top: 20px;
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">🌿 FarmLease</div>

    <h2>Reset Password</h2>

    <p class="subtitle">Recover your FarmLease account.</p>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if ($step == 1) { ?>

        <form method="POST">

            <label>Registered Phone Number</label>

            <input type="tel" name="phone"
                   placeholder="Enter phone number" required>

            <button type="submit" name="send_otp">
                Generate Demo OTP
            </button>

        </form>

    <?php } elseif ($step == 2) { ?>

        <div class="demo-note">
            Demo Mode: OTP is displayed on this screen, not sent by SMS.
        </div>

        <form method="POST">

            <label>Enter 6-Digit OTP</label>

            <input type="text" name="otp"
                   maxlength="6" pattern="[0-9]{6}"
                   inputmode="numeric"
                   placeholder="Enter OTP" required>

            <button type="submit" name="verify_otp">
                Verify OTP
            </button>

        </form>

    <?php } elseif ($step == 3 && !empty($_SESSION['otp_verified'])) { ?>

        <form method="POST">

            <label>New Password</label>

            <input type="password" name="password"
                   minlength="8" placeholder="New password" required>

            <label>Confirm Password</label>

            <input type="password" name="confirm_password"
                   minlength="8" placeholder="Confirm password" required>

            <button type="submit" name="change_password">
                Update Password
            </button>

        </form>

    <?php } ?>

    <div class="back">
        <a href="login.php">← Back to Login</a>
    </div>

</div>

</body>
</html>