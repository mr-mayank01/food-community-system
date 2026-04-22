<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: ../login.php");
    exit();
}

$receiver = $_SESSION['user_id'];

// Query using * to avoid specific column name errors
// Added aliases to handle potential duplicate 'id' columns
$query = "
SELECT 
    fi.*, 
    fr.status as order_status, 
    fr.donor_id, 
    u.name as donor_name
FROM food_requests fr
JOIN food_items fi ON fi.id = fr.food_id
JOIN users u ON fr.donor_id = u.id
WHERE fr.receiver_id='$receiver'
ORDER BY fi.id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | FoodShare Premium</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --success: #10b981;
            --warning: #f59e0b;
            --bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: #1e293b;
            padding: 40px 0;
        }

        .order-container { max-width: 900px; margin: 0 auto; padding: 0 20px; }

        .page-header { margin-bottom: 40px; }
        .page-header h2 { font-weight: 800; letter-spacing: -1px; }

        /* --- ORDER CARD --- */
        .order-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.05);
        }

        /* Status Badge */
        .status-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-accepted { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef3c7; color: #92400e; }

        /* Info Layout */
        .food-thumb {
            width: 100px; height: 100px;
            border-radius: 18px;
            object-fit: cover;
            background: #f1f5f9;
        }

        .order-details h4 { font-weight: 800; margin-bottom: 5px; }
        
        .meta-info {
            font-size: 14px;
            color: #64748b;
            display: flex;
            gap: 20px;
            margin: 10px 0;
        }

        .pickup-box {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 15px;
            font-size: 13px;
            margin-top: 15px;
            border-left: 4px solid var(--primary);
        }

        /* --- ACTION BUTTONS --- */
        .btn-chat {
            background: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-chat:hover {
            background: #3730a3;
            color: white;
            box-shadow: 0 8px 15px rgba(67, 97, 238, 0.2);
        }

        .btn-outline {
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-outline:hover { background: #f8fafc; color: #1e293b; }

        .empty-state {
            text-align: center;
            padding: 80px 0;
        }
    </style>
</head>
<body>

<div class="order-container">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <a href="receiver_dashboard.php" class="text-decoration-none text-muted small fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
            <h2>📦 My Food Requests</h2>
        </div>
        <div class="text-end">
            <span class="badge bg-white text-dark shadow-sm p-2 rounded-3 border">
                Total: <?= mysqli_num_rows($result) ?>
            </span>
        </div>
    </div>

    <?php 
    if(mysqli_num_rows($result) == 0){
        echo "
        <div class='empty-state'>
            <i class='fas fa-receipt fa-4x text-muted mb-3'></i>
            <h3>No orders yet</h3>
            <p class='text-muted'>Explore the market and request some fresh food!</p>
            <a href='browse_food.php' class='btn btn-primary rounded-pill px-4 mt-3'>Browse Food</a>
        </div>";
    }

    while($row = mysqli_fetch_assoc($result)) { 
        // Get single image
        $f_id = $row['id'];
        $img_q = mysqli_query($conn, "SELECT image_path FROM food_images WHERE food_id='$f_id' LIMIT 1");
        $img_data = mysqli_fetch_assoc($img_q);
        $img = $img_data ? "../uploads/food_images/".$img_data['image_path'] : "https://via.placeholder.com/100";
        
        $is_accepted = ($row['order_status'] == 'accepted');
    ?>

        <div class="order-card shadow-sm">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="d-flex gap-3">
                    <img src="<?= $img ?>" class="food-thumb">
                    <div class="order-details">
                        <span class="status-pill <?= $is_accepted ? 'status-accepted' : 'status-pending' ?>">
                            <i class="fas <?= $is_accepted ? 'fa-check-circle' : 'fa-clock' ?> me-1"></i>
                            <?= ucfirst($row['order_status']) ?>
                        </span>
                        <h4 class="mt-2"><?= $row['title'] ?></h4>
                        <div class="meta-info">
                            <span><i class="fas fa-user-circle me-1"></i> Donor: <b><?= $row['donor_name'] ?></b></span>
                            <span><i class="fas fa-wallet me-1"></i> ₹<?= $row['price'] ?></span>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <a href="view_food.php?id=<?= $row['id'] ?>" class="btn-outline small">View Listing</a>
                </div>
            </div>

            <?php if($is_accepted): ?>
                <div class="pickup-box">
                    <div class="fw-bold mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Pickup Address:</div>
                    <div><?= $row['address'] ?: 'Contact donor for exact location details.' ?></div>
                </div>
            <?php endif; ?>

            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="text-muted small">Request ID: #ORD-<?= 1000 + $row['id'] ?></span>
                <div class="d-flex gap-2">
                    <a href="chat.php?food=<?= $row['id'] ?>&donor=<?= $row['donor_id'] ?>" class="btn-chat">
                        <i class="far fa-comment-dots"></i> Message Donor
                    </a>
                </div>
            </div>
        </div>

    <?php } ?>
</div>

</body>
</html>