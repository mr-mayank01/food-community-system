<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: ../login.php");
    exit();
}

// Fetch only available food
$query = "SELECT * FROM food_items WHERE status='available' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Fresh Meals | FoodLink</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #10b981;
            --secondary: #3b82f6;
            --dark: #0f172a;
            --light-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light-bg);
            color: var(--dark);
        }

        .navbar-custom {
            background: white;
            padding: 20px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            margin-bottom: 40px;
        }

        .section-title {
            font-weight: 800;
            font-size: 32px;
            letter-spacing: -1px;
            margin-bottom: 30px;
        }

        /* --- SEARCH & FILTERS --- */
        .filter-chip {
            padding: 8px 20px;
            border-radius: 50px;
            background: white;
            border: 1px solid #e2e8f0;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            color: var(--dark);
            display: inline-block;
            margin-right: 10px;
        }

        .filter-chip:hover, .filter-chip.active {
            background: var(--dark);
            color: white;
            border-color: var(--dark);
        }

        /* --- PREMIUM FOOD CARD --- */
        .food-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
            position: relative;
            height: 100%;
        }

        .food-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.08);
        }

        .img-container {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .food-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .food-card:hover img {
            transform: scale(1.1);
        }

        /* Badges */
        .badge-type {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            z-index: 10;
        }

        .badge-free { background: var(--primary); color: white; }
        .badge-paid { background: #f59e0b; color: white; }

        .expiry-tag {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(5px);
            color: white;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Card Content */
        .card-body-custom {
            padding: 20px;
        }

        .food-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .food-meta {
            font-size: 13px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .price-tag {
            font-weight: 800;
            font-size: 20px;
            color: var(--dark);
        }

        .btn-view {
            width: 100%;
            background: #f1f5f9;
            color: var(--dark);
            border: none;
            padding: 12px;
            border-radius: 14px;
            font-weight: 700;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: 0.3s;
        }

        .btn-view:hover {
            background: var(--dark);
            color: white;
        }

        .no-data {
            text-align: center;
            padding: 100px 0;
        }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="receiver_dashboard.php" class="text-decoration-none text-dark fw-bold">
            <i class="fas fa-chevron-left me-2"></i> Dashboard
        </a>
        <div class="fw-800 fs-4">😋 Food Market</div>
        <div class="dropdown">
            <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['name']; ?>&background=10b981&color=fff" class="rounded-circle" width="40">
        </div>
    </div>
</nav>

<div class="container">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h1 class="section-title">Available Fresh Meals</h1>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="#" class="filter-chip active">All Food</a>
            <a href="#" class="filter-chip">Free</a>
            <a href="#" class="filter-chip">Vegetarian</a>
        </div>
    </div>

    <div class="row g-4">
        <?php 
        if (mysqli_num_rows($result) == 0) {
            echo "<div class='no-data col-12'>
                    <i class='fas fa-box-open fa-4x text-muted mb-3'></i>
                    <h3>No food available right now</h3>
                    <p class='text-muted'>Check back later for fresh updates!</p>
                  </div>";
        }

        while($row = mysqli_fetch_assoc($result)) {
            // Get Image
            $img_query = mysqli_query($conn, "SELECT image_path FROM food_images WHERE food_id=".$row['id']." LIMIT 1");
            $img_data = mysqli_fetch_assoc($img_query);
            $img = ($img_data) ? "../uploads/food_images/".$img_data['image_path'] : "https://via.placeholder.com/400x300?text=No+Image";
            
            // Check Price Type
            $is_free = ($row['price'] == 0);
        ?>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="food-card">
                <div class="img-container">
                    <span class="badge-type <?php echo $is_free ? 'badge-free' : 'badge-paid'; ?>">
                        <?php echo $is_free ? '<i class="fas fa-heart me-1"></i> FREE' : '₹'.$row['price']; ?>
                    </span>
                    
                    <img src="<?php echo $img; ?>" alt="Food Image">
                    
                    <div class="expiry-tag">
                        <i class="far fa-clock me-1"></i> Expires: <?php echo date('h:i A', strtotime($row['expiry_date'])); ?>
                    </div>
                </div>

                <div class="card-body-custom">
                    <h5 class="food-title"><?php echo $row['title']; ?></h5>
                    
                    <div class="food-meta">
                        <span><i class="fas fa-users text-primary me-1"></i> <?php echo $row['quantity'] ?? '1-2'; ?> People</span>
                        <span><i class="fas fa-map-marker-alt text-danger me-1"></i> 1.2 km</span>
                    </div>

                    <p class="text-muted small mb-3">
                        <?php echo substr($row['description'], 0, 60); ?>...
                    </p>

                    <a href="view_food.php?id=<?php echo $row['id']; ?>" class="btn-view">
                        View Details <i class="fas fa-arrow-right ms-1" style="font-size: 12px;"></i>
                    </a>
                </div>
            </div>
        </div>

        <?php } ?>
    </div>
</div>

<br><br>

</body>
</html>