<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: ../login.php");
    exit();
}

$receiver_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "Invalid request!";
    exit();
}

$food_id = $_GET['id'];

// Fetch food
$food = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_items WHERE id='$food_id'"));
if (!$food) {
    echo "Food not found!";
    exit();
}

// Prevent receiver from requesting their own food
if ($food['donor_id'] == $receiver_id) {
    echo "<script>alert('You cannot request your own food!'); window.location='browse_food.php';</script>";
    exit();
}

// Check if someone already made a pending request
$pending = mysqli_query($conn, 
    "SELECT * FROM food_requests WHERE food_id='$food_id' AND status='pending' LIMIT 1");

if (mysqli_num_rows($pending) > 0) {
    echo "<script>alert('Another receiver has already requested this item!'); window.location='browse_food.php';</script>";
    exit();
}

// Check if receiver already requested this food
$already = mysqli_query($conn, 
    "SELECT * FROM food_requests WHERE food_id='$food_id' AND receiver_id='$receiver_id' LIMIT 1");

if (mysqli_num_rows($already) > 0) {
    echo "<script>alert('You already requested this item!'); window.location='browse_food.php';</script>";
    exit();
}

// Insert request
mysqli_query($conn, 
    "INSERT INTO food_requests (food_id, donor_id, receiver_id, status) 
     VALUES ('$food_id', '{$food['donor_id']}', '$receiver_id', 'pending')");

// Update food status = pending_request
mysqli_query($conn, 
    "UPDATE food_items SET status='pending_request' WHERE id='$food_id'");

// Redirect user
echo "<script>
alert('Your request has been sent to the donor!');
window.location='browse_food.php';
</script>";
?>