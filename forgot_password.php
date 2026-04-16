<?php
include("../db/config.php");
$msg = "";

if (isset($_POST['reset'])) {
    $username = $_POST['username'];
    $newpass = $_POST['new_password'];

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows === 1) {
        $conn->query("UPDATE users SET password='$newpass' WHERE username='$username'");
        $msg = "Password reset successful. You can login now.";
    } else {
        $msg = "Username not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#6a8cff,#4e6ef2);
    font-family:Arial;
}
.box{
    background:#fff;
    padding:35px;
    width:360px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    animation: fadeIn 0.8s ease;
}
@keyframes fadeIn{
    from{opacity:0}
    to{opacity:1}
}
.input-box{
    position:relative;
}
.input-box i{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#777;
}
input{
    width:100%;
    padding:12px 12px 12px 36px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#4e6ef2;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.msg{
    font-size:14px;
    margin-bottom:10px;
    color:green;
}
.error{color:red}
</style>
</head>

<body>

<div class="box">
    <h2><i class="fa fa-key"></i> Reset Password</h2>

    <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

    <form method="POST">
        <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <i class="fa fa-lock"></i>
            <input type="password" name="new_password" placeholder="New Password" required>
        </div>

        <button name="reset">
            <i class="fa fa-refresh"></i> Reset Password
        </button>
    </form>

    <div class="link">
        <a href="../index.php">Back to Login</a>
    </div>
</div>

</body>
</html>
