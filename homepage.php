<?php
// homepage.php - Protected homepage for Fruit Shop
require_once 'auth_check.php';
$user = getUserDetails($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Copy your existing homepage.css styles here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
        }

        body {
            background-color: #fefcf5;
            color: #2e3b2c;
        }

        .navbar {
            background-color: #ffffff;
            padding: 1rem 5%;
            box-shadow: 0 10px 25px rgba(0, 40, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #f7c35c;
        }

        .logo {
            font-size: 1.9rem;
            font-weight: 700;
            color: #3b6e4b;
        }

        .logo i {
            color: #f7a35c;
            margin-right: 6px;
        }

        .nav-links {
            display: flex;
            gap: 0.8rem;
        }

        .nav-links a {
            text-decoration: none;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            color: #2d4f3b;
            background-color: #f8f9ee;
            transition: all 0.2s ease;
        }

        .nav-links a:hover {
            background-color: #f7c35c;
            transform: translateY(-2px);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .welcome-text {
            color: #3b6e4b;
            font-weight: 500;
        }

        .welcome-text i {
            color: #f7a35c;
            margin-right: 5px;
        }

        .logout-btn {
            background: #f7c35c;
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            color: #2d4f3b;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: #e67e22;
            color: white;
        }

        .main-content {
            max-width: 1300px;
            margin: 2rem auto;
            padding: 0 5%;
        }

        .hero-banner {
            background: #f2d6a7;
            border-radius: 80px;
            padding: 3rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .hero-banner h1 {
            font-size: 3rem;
            color: #2f5631;
        }

        .fruit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .fruit-card {
            background: white;
            border-radius: 35px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 18px 30px -8px rgba(60, 80, 20, 0.2);
        }

        .fruit-card i {
            font-size: 3rem;
            color: #f09b43;
        }

        .price-tag {
            font-weight: 700;
            font-size: 1.6rem;
            color: #bf6f2c;
        }

        .btn-add {
            background: #f7b731;
            border: none;
            padding: 0.5rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            color: #1d3a23;
            cursor: pointer;
            margin-top: 0.7rem;
        }

        .btn-add:hover {
            background: #faa41b;
        }

        .footer {
            background-color: #283b2b;
            color: #f0e8d5;
            text-align: center;
            padding: 1.8rem;
            margin-top: 2.5rem;
        }

        .flash-message {
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 10px;
        }

        .flash-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .flash-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- Navbar with user info -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-apple-alt"></i> FreshFruit
        </div>
        <div class="nav-links">
            <a href="homepage.php"><i class="fas fa-home"></i> Home</a>
            <a href="servicepage.php"><i class="fas fa-hand-holding-heart"></i> Services</a>
            <a href="fruits.php"><i class="fas fa-carrot"></i> Fruits</a>
            <a href="aboutus.php"><i class="fas fa-leaf"></i> About us</a>
            <a href="contactus.php"><i class="fas fa-envelope"></i> Contact us</a>
        </div>
        <div class="user-menu">
            <span class="welcome-text">
                <i class="fas fa-user-circle"></i> Welcome, <?php echo htmlspecialchars($user['full_name']); ?>
            </span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <main class="main-content">
        <!-- Display flash messages -->
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="flash-message flash-<?php echo $_SESSION['flash_type']; ?>">
                <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
                unset($_SESSION['flash_type']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Hero banner -->
        <div class="hero-banner">
            <h1><i class="fas fa-basket-shopping"></i> Fresh fruits, delivered to you</h1>
            <p style="font-size: 1.4rem; margin: 1rem;">Hand-picked, organic & always fresh</p>
            <button class="btn-add" onclick="window.location.href='fruits.php'">Shop Now</button>
        </div>

        <!-- Featured fruits -->
        <h2 style="margin: 2rem 0;">Today's Favorites</h2>
        <div class="fruit-grid">
            <div class="fruit-card">
                <i class="fas fa-apple-whole"></i>
                <h3>Honey Apples</h3>
                <span class="price-tag">$4.99/kg</span><br>
                <button class="btn-add">Add to Cart</button>
            </div>
            <div class="fruit-card">
                <i class="fas fa-lemon"></i>
                <h3>Sweet Lemons</h3>
                <span class="price-tag">$3.49/kg</span><br>
                <button class="btn-add">Add to Cart</button>
            </div>
            <div class="fruit-card">
                <i class="fas fa-apple-alt"></i>
                <h3>Pink Lady</h3>
                <span class="price-tag">$5.90/kg</span><br>
                <button class="btn-add">Add to Cart</button>
            </div>
            <div class="fruit-card">
                <i class="fas fa-pepper-hot"></i>
                <h3>Mango Magic</h3>
                <span class="price-tag">$6.25/kg</span><br>
                <button class="btn-add">Add to Cart</button>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p><i class="fas fa-copyright"></i> 2025 FreshFruit — from farm to fork</p>
    </footer>
</body>
</html>
