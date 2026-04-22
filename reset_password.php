<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['reset'])){

    $otp = $_POST['otp'];
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if($otp == $_SESSION['reset_otp']){

        $email = $_SESSION['reset_email'];

        $conn->query("UPDATE users SET password='$new_pass' WHERE email='$email'");

        session_destroy();

        echo "Password Updated Successfully!";
        echo "<br><a href='login.php'>Login Now</a>";

    } else {
        $message = "Invalid OTP!";
    }
}
?>

<form method="POST">
    <h2>Reset Password</h2>

    <input type="text" name="otp" placeholder="Enter OTP" required><br><br>
    <input type="password" name="password" placeholder="New Password" required><br><br>

    <button name="reset">Reset Password</button>
</form>

<p><?php echo $message; ?></p>