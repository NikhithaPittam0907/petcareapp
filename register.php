<?php
include("../db/config.php");
$msg = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username && $password) {
        $check = $conn->query("SELECT * FROM users WHERE username='$username'");
        if ($check->num_rows > 0) {
            $msg = "Username already exists";
        } else {
            $conn->query("INSERT INTO users (username, password) VALUES ('$username','$password')");
            $msg = "Registration successful. You can login now.";
        }
    } else {
        $msg = "All fields are required";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register | Pet Care Portal</title>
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
    padding:30px;
    width:320px;
    border-radius:10px;
    text-align:center;
}
input,button{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    background:#4e6ef2;
    color:white;
    border:none;
    cursor:pointer;
}
.msg{color:red;font-size:14px;}
</style>
</head>

<body>
<div class="box">
<h2>Create Account</h2>
<?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
</form>

<p>Already have an account? <a href="../index.php">Login</a></p>
</div>
</body>
</html>
