<?php
session_start();
include "../config/db.php";

if (!isset($_GET['id'])) {
    die("Invalid food request.");
}

$food_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch Food & Donor Details (Join query for name and status)
$food_query = "SELECT fi.*, u.name as donor_name, u.id as donor_id 
               FROM food_items fi 
               JOIN users u ON fi.donor_id = u.id 
               WHERE fi.id='$food_id'";
$food_res = mysqli_query($conn, $food_query);
$food = mysqli_fetch_assoc($food_res);

if (!$food) { die("Food item not found."); }

// Fetch All Images
$images = mysqli_query($conn, "SELECT image_path FROM food_images WHERE food_id='$food_id'");
$all_images = [];
while($img = mysqli_fetch_assoc($images)) {
    $all_images[] = $img['image_path'];
}

// Default Image if none exists
$main_img = !empty($all_images) ? "../uploads/food_images/".$all_images[0] : "https://via.placeholder.com/600x400?text=No+Image+Available";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $food['title'] ?> | FoodLink</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #10b981;
            --dark: #0f172a;
            --accent: #3b82f6;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: var(--dark);
            padding-bottom: 50px;
        }

        /* --- GALLERY SECTION --- */
        .main-img-box {
            width: 100%;
            height: 450px;
            border-radius: 24px;
            overflow: hidden;
            background: #e2e8f0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            position: relative;
        }

        .main-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s ease-in-out;
        }

        .thumb-scroll {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 5px;
            scrollbar-width: none;
        }

        .thumb-box {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: 0.3s;
            flex-shrink: 0;
        }

        .thumb-box img { width: 100%; height: 100%; object-fit: cover; }

        .thumb-box.active {
            border-color: var(--primary);
            transform: scale(1.05);
        }

        /* --- INFO CONTENT --- */
        .details-card {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            height: 100%;
        }

        .badge-status {
            padding: 6px 16px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
        }

        .price-badge {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
        }

        .info-pill {
            background: #f1f5f9;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .donor-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: #fdfdfd;
            border: 1px solid #f1f5f9;
            border-radius: 15px;
            margin: 25px 0;
        }

        /* --- BUTTONS --- */
        .btn-request {
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-weight: 800;
            width: 100%;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
            margin-bottom: 12px;
        }

        .btn-request:hover {
            background: #059669;
            transform: translateY(-3px);
            color: white;
        }

        .btn-chat {
            background: #fff;
            color: var(--accent);
            border: 2px solid var(--accent);
            padding: 14px;
            border-radius: 16px;
            font-weight: 700;
            width: 100%;
            display: block;
            text-align: center;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-chat:hover {
            background: var(--accent);
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <a href="browse_food.php" class="text-decoration-none text-muted fw-bold mb-4 d-inline-block">
        <i class="fas fa-arrow-left me-2"></i> Back to Market
    </a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="main-img-box">
                <img src="<?= $main_img ?>" id="bigImg" alt="Main Food Image">
            </div>
            
            <div class="thumb-scroll">
                <?php if(!empty($all_images)): ?>
                    <?php foreach($all_images as $index => $path): ?>
                        <div class="thumb-box <?= $index == 0 ? 'active' : '' ?>" onclick="switchImg(this, '../uploads/food_images/<?= $path ?>')">
                            <img src="../uploads/food_images/<?= $path ?>">
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="details-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge-status bg-success-subtle text-success">Available Now</span>
                    <div class="price-badge">
                        <?= ($food['price'] == 0) ? '<span class="text-success">FREE</span>' : '₹'.$food['price'] ?>
                    </div>
                </div>

                <h1 class="fw-extrabold mb-2"><?= $food['title'] ?></h1>
                <p class="text-muted mb-4"><?= $food['description'] ?></p>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <div class="info-pill"><i class="fas fa-users text-primary"></i> <?= $food['quantity'] ?? 'Multiple' ?> Servings</div>
                    </div>
                    <div class="col-6">
                        <div class="info-pill"><i class="fas fa-clock text-danger"></i> Exp: <?= date('h:i A', strtotime($food['expiry_date'])) ?></div>
                    </div>
                </div>

                <h6 class="fw-bold mb-2">Ingredients</h6>
                <div class="p-3 bg-light rounded-3 mb-4" style="font-size: 14px;">
                    <?= $food['ingredients'] ?: 'No specific ingredients listed.' ?>
                </div>

                <div class="donor-meta">
                    <img src="https://ui-avatars.com/api/?name=<?= $food['donor_name'] ?>&background=random" class="rounded-circle" width="40">
                    <div>
                        <small class="text-muted d-block">Listed By</small>
                        <span class="fw-bold"><?= $food['donor_name'] ?></span>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Verified Donor</span>
                    </div>
                </div>

                <?php if ($_SESSION['role'] == 'receiver') { ?>
                    <form action="request_food.php" method="GET">
                        <input type="hidden" name="id" value="<?= $food_id ?>">
                        <button type="submit" class="btn-request">
                            Request This Meal <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </form>
                <?php } ?>

                <a href="chat.php?food=<?= $food_id ?>&donor=<?= $food['donor_id'] ?>" class="btn-chat">
                    <i class="far fa-comments me-2"></i> Chat with Donor
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function switchImg(element, src) {
        // Change main image
        document.getElementById('bigImg').src = src;
        
        // Remove active class from all thumbnails
        document.querySelectorAll('.thumb-box').forEach(box => {
            box.classList.remove('active');
        });
        
        // Add active class to clicked thumbnail
        element.classList.add('active');
    }
</script>

</body>
</html>