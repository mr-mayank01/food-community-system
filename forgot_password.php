<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['send'])){

    $email = $_POST['email'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($result->num_rows > 0){

        $otp = rand(100000,999999);
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_email'] = $email;

        // TEMP (later we replace with email)
        echo "<script>alert('Your OTP is: $otp');</script>";

        header("refresh:1;url=reset_password.php");
        exit();

    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background: linear-gradient(135deg,#141e30,#243b55);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card */
.card {
    width:380px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    text-align:center;
    animation:fadeIn .4s;
}

@keyframes fadeIn {
    from {opacity:0; transform:translateY(20px);}
    to {opacity:1; transform:translateY(0);}
}

h2 {
    color:#243b55;
}

p {
    color:#555;
    font-size:14px;
}

input {
    width:100%;
    padding:12px;
    margin-top:15px;
    border-radius:8px;
    border:1px solid #ccc;
}

input:focus {
    border-color:#243b55;
    box-shadow:0 0 5px rgba(36,59,85,0.4);
}

button {
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#243b55;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

button:hover {
    background:#1b2a40;
}

.msg {
    color:red;
    margin-top:10px;
}

.back {
    margin-top:15px;
}

.back a {
    text-decoration:none;
    color:#243b55;
    font-size:14px;
}

.back a:hover {
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="card">

    <h2>Forgot Password 🔒</h2>
    <p>Enter your registered email to receive OTP</p>

    <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button name="send">Send OTP</button>
    </form>

    <div class="back">
        <a href="login.php">← Back to Login</a>
    </div>

</div>

</body>
</html>