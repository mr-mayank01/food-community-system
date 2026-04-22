<?php
session_start();
include "../config/db.php";

$receiver = $_SESSION['user_id'];
$food_id = $_GET['id'];

// check already requested
$check = mysqli_query($conn,
"SELECT * FROM food_requests 
 WHERE food_id='$food_id' AND receiver_id='$receiver'");

if(mysqli_num_rows($check) > 0){
    echo "<script>alert('Already Requested!'); window.location='browse_food.php';</script>";
    exit;
}

// get donor
$f = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT donor_id FROM food_items WHERE id='$food_id'"));

$donor = $f['donor_id'];

// insert request
mysqli_query($conn,
"INSERT INTO food_requests(food_id, donor_id, receiver_id, status)
VALUES('$food_id','$donor','$receiver','pending')");

echo "<script>
alert('Request Sent!');
window.location='browse_food.php';
</script>";
?>