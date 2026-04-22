<?php
session_start();
include("../config/db.php");

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Safe Database Queries (Using * to prevent 'Unknown column' errors)
$total_orders = $conn->query("SELECT * FROM food_requests WHERE receiver_id = '$user_id'")->num_rows;
$pending_requests = $conn->query("SELECT * FROM food_requests WHERE receiver_id = '$user_id' AND status = 'pending'")->num_rows;
$available_food = $conn->query("SELECT * FROM food_items WHERE status = 'available'")->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receiver Dashboard | FoodLink Premium</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --accent: #00d2ff;
            --main-gradient: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%);
            --sidebar-bg: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f8;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- MODERN SIDEBAR --- */
        .sidebar {
            width: 280px;
            height: calc(100vh - 40px);
            background: var(--sidebar-bg);
            position: fixed;
            left: 20px;
            top: 20px;
            border-radius: 24px;
            padding: 30px 0;
            color: white;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 0 30px;
            font-size: 24px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 50px;
            color: var(--accent);
        }

        .nav-links { list-style: none; padding: 0 15px; }
        .nav-links li { margin-bottom: 8px; }
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #94a3b8;
            padding: 14px 20px;
            text-decoration: none;
            font-weight: 600;
            border-radius: 16px;
            transition: 0.3s all ease;
        }

        .nav-links a:hover, .nav-links a.active {
            background: var(--main-gradient);
            color: white;
            transform: translateX(5px);
        }

        /* --- MAIN SECTION --- */
        .main-content {
            margin-left: 320px;
            padding: 40px 40px 40px 20px;
        }

        /* --- TOP NAV --- */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .search-bar {
            background: white;
            padding: 10px 25px;
            border-radius: 50px;
            width: 400px;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        }

        .search-bar input { border: none; outline: none; width: 100%; margin-left: 10px; font-size: 14px; }

        /* --- WELCOME BANNER (Glassmorphism) --- */
        .welcome-hero {
            background: var(--main-gradient);
            border-radius: 32px;
            padding: 50px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(58, 123, 213, 0.3);
            margin-bottom: 40px;
        }

        .welcome-hero h1 { font-weight: 800; font-size: 36px; margin-bottom: 15px; }
        .welcome-hero p { font-size: 18px; opacity: 0.9; max-width: 600px; }
        
        .hero-shapes {
            position: absolute; right: -50px; top: -50px;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        /* --- STAT CARDS --- */
        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            border: none;
            transition: 0.4s;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .stat-card:hover { transform: translateY(-10px); }
        .stat-card h2 { font-weight: 800; font-size: 32px; margin: 10px 0; }
        .stat-card .label { color: #64748b; font-weight: 600; font-size: 14px; }

        .stat-icon {
            width: 60px; height: 60px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin-bottom: 20px;
        }

        /* --- ACTION BOX --- */
        .action-box {
            background: white;
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            border: 2px dashed #e2e8f0;
            transition: 0.3s;
        }

        .action-box:hover { border-color: var(--accent); background: #fafcfe; }

        .btn-premium {
            background: var(--main-gradient);
            color: white;
            padding: 15px 40px;
            border-radius: 18px;
            text-decoration: none;
            font-weight: 800;
            display: inline-block;
            box-shadow: 0 10px 20px rgba(58, 123, 213, 0.2);
            transition: 0.3s;
        }

        .btn-premium:hover { transform: scale(1.05); color: white; }

        @media (max-width: 992px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-bolt"></i>
        <span>FoodLink</span>
    </div>
    
    <ul class="nav-links">
        <li><a href="receiver_dashboard.php" class="active"><i class="fas fa-chart-pie"></i> Overview</a></li>
        <li><a href="browse_food.php"><i class="fas fa-utensils"></i> Browse Meals</a></li>
        <li><a href="my_orders.php"><i class="fas fa-clipboard-list"></i> Order History</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li style="margin-top: 100px;">
            <a href="../logout.php" style="color: #ff4757;">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<main class="main-content">
    
    <div class="top-nav">
        <div class="search-bar">
            <i class="fas fa-search text-muted"></i>
            <input type="text" placeholder="Search for nearby food providers...">
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <h6 class="mb-0 fw-bold"><?= $name ?></h6>
                <span class="text-success small fw-bold"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Online</span>
            </div>
            <img src="https://ui-avatars.com/api/?name=<?= $name ?>&background=00d2ff&color=fff&bold=true" class="rounded-circle shadow-sm" width="50">
        </div>
    </div>

    <div class="welcome-hero">
        <div class="hero-shapes"></div>
        <h1>Good Morning, <?= explode(' ', $name)[0] ?>!</h1>
        <p>There are <b><?= $available_food ?></b> fresh meal listings available in your area right now. Grab yours and help us save food.</p>
        <br>
        <a href="browse_food.php" class="btn btn-light btn-lg rounded-pill fw-bold px-5" style="color: #3a7bd5;">Find Meals <i class="fas fa-arrow-right ms-2"></i></a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="stat-icon" style="background: rgba(0, 210, 255, 0.1); color: #00d2ff;">
                    <i class="fas fa-hamburger"></i>
                </div>
                <div class="label">Available Listings</div>
                <h2><?= $available_food ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="stat-icon" style="background: rgba(58, 123, 213, 0.1); color: #3a7bd5;">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <div class="label">Total Orders</div>
                <h2><?= $total_orders ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="stat-icon" style="background: rgba(255, 159, 67, 0.1); color: #ff9f43;">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="label">Pending Requests</div>
                <h2><?= $pending_requests ?></h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="action-box h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" width="100" class="mb-4">
                <h3 class="fw-extrabold">Ready to Explore?</h3>
                <p class="text-muted px-4">Browse through verified food listings from hotels, restaurants, and hostels nearby.</p>
                <a href="browse_food.php" class="btn-premium">Browse Food Market</a>
            </div>
        </div>
        <div class="col-md-5">
            <div class="action-box h-100" style="background: var(--sidebar-bg); border: none; color: white;">
                <i class="fas fa-history fa-3x mb-4 text-accent" style="color: var(--accent);"></i>
                <h3 class="fw-bold">My Recent Activity</h3>
                <p class="text-muted small">You have <b><?= $pending_requests ?></b> requests waiting for donor approval.</p>
                <a href="my_orders.php" class="btn btn-outline-light rounded-pill px-4 mt-3">Track My Orders</a>
            </div>
        </div>
    </div>

</main>

</body>
</html>