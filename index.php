<?php
session_start();

$loggedIn = isset($_SESSION['user_id']);
$dashboard = "";

if ($loggedIn) {
    $dashboard = ($_SESSION['role'] == 'owner')
        ? 'dashboard.php'
        : 'farmer_dashboard.php';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmLease - Agricultural Land Rental</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: #f4f7ef;
    color: #173b27;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 8%;
    background: #123d27;
    color: white;
}

.logo {
    font-size: 27px;
    font-weight: bold;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 25px;
}

.navbar a:hover {
    color: #a6d96a;
}

.hero {
    min-height: 520px;
    display: flex;
    align-items: center;
    padding: 50px 8%;
    color: white;
    background:
    linear-gradient(rgba(0,35,18,.72), rgba(0,35,18,.72)),
    url("https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80");
    background-size: cover;
    background-position: center;
}

.hero-content {
    max-width: 650px;
}

.hero h1 {
    color: white;
    font-size: 52px;
    line-height: 1.2;
}

.hero p {
    font-size: 19px;
    line-height: 1.6;
    margin-bottom: 30px;
}

.btn {
    display: inline-block;
    padding: 14px 27px;
    border-radius: 7px;
    background: #a6d96a;
    color: #153d27;
    text-decoration: none;
    font-weight: bold;
    margin-right: 12px;
}

.btn-outline {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.features {
    padding: 55px 8%;
    text-align: center;
}

.feature-container {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
    margin-top: 30px;
}

.feature-card {
    background: white;
    padding: 28px;
    width: 240px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
    transition: .3s;
}

.feature-card:hover {
    transform: translateY(-5px);
}

.feature-card h3 {
    color: #176b45;
}

footer {
    background: #123d27;
    color: white;
    text-align: center;
    padding: 20px;
}

@media(max-width:600px) {
    .hero h1 {
        font-size: 36px;
    }

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .navbar a {
        margin: 0 8px;
    }
}
</style>
</head>

<body>

<header class="navbar">

    <div class="logo">🌿 FarmLease</div>

    <nav>
        <a href="index.php">Home</a>

        <?php if ($loggedIn) { ?>

            <a href="<?php echo $dashboard; ?>">Dashboard</a>
            <a href="logout.php">Logout</a>

        <?php } else { ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php } ?>
    </nav>

</header>

<section class="hero">

    <div class="hero-content">

        <h1>Find Your Perfect Agricultural Land</h1>

        <p>
            Connect landowners and farmers through one simple platform.
            Discover agricultural land and make leasing easier.
        </p>

        <?php if ($loggedIn) { ?>

            <a href="<?php echo $dashboard; ?>" class="btn">
                Go to Dashboard
            </a>

        <?php } else { ?>

            <a href="login.php" class="btn">Login</a>

            <a href="register.php" class="btn btn-outline">
                Get Started
            </a>

        <?php } ?>

    </div>

</section>

<section class="features">

    <h2>Why Choose FarmLease?</h2>

    <p>Everything you need for easier agricultural land rental.</p>

    <div class="feature-container">

        <div class="feature-card">
            <h3>🌾 Find Land</h3>
            <p>Explore available agricultural lands in different locations.</p>
        </div>

        <div class="feature-card">
            <h3>🤝 Easy Booking</h3>
            <p>Send lease requests and manage your rental process easily.</p>
        </div>

        <div class="feature-card">
            <h3>📄 Secure Documents</h3>
            <p>Upload and manage important agricultural land documents.</p>
        </div>

    </div>

</section>

<footer>
    <p>© 2026 FarmLease | Smart Agricultural Land Rental Platform</p>
</footer>

</body>
</html>