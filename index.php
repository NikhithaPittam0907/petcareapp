<?php include("db/config.php"); $error = "";  if (isset($_POST['login'])) {     $username = trim($_POST['username']);     $password = trim($_POST['password']);      $sql = "SELECT user_id, username FROM users              WHERE username='$username' AND password='$password'";     $result = $conn->query($sql);      if ($result && $result->num_rows === 1) {         $row = $result->fetch_assoc();          $_SESSION['user_id'] = $row['user_id'];         $_SESSION['username'] = $row['username'];         $_SESSION['access_token'] = bin2hex(random_bytes(16));          header("Location: dashboard.php?token=" . $_SESSION['access_token']);         exit();     } else {         $error = "Invalid username or password";     } } ?>  

<!DOCTYPE html>
<html>
<head>
<title>Pet Care Portal | Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background-image: url("/images/bg.jpeg");
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    font-family: Arial, sans-serif;
}

.box{
    background: rgba(255,255,255,0.95);
    padding:40px;
    width:360px;
    border-radius:14px;
    text-align:center;
    box-shadow:0 12px 35px rgba(0,0,0,0.3);
    animation: slideUp 0.8s ease;
}

@keyframes slideUp{
    from{transform:translateY(40px);opacity:0}
    to{transform:translateY(0);opacity:1}
}

h2{ margin-bottom:6px; }

.subtitle{
    font-size:14px;
    color:#666;
    margin-bottom:25px;
}

.input-box{ position:relative; }

.input-box i{
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    color:#777;
}

input{
    width:100%;
    padding:12px 12px 12px 40px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#4e6ef2;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
}

button:hover{ background:#3a56d4; }

.link{
    margin-top:14px;
    font-size:14px;
}

.link a{
    color:#4e6ef2;
    text-decoration:none;
    font-weight:bold;
}

.error{
    color:red;
    font-size:14px;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="box">
    <h2><i class="fa fa-paw"></i> Pet Care Portal</h2>
    <div class="subtitle">Digital Pet Health & Activity Tracker</div>

    <?php if ($error) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" name="login">
            <i class="fa fa-sign-in-alt"></i> Login
        </button>
    </form>

    <div class="link">
        <a href="auth/forgot_password.php">Forgot password?</a>
    </div>

    <div class="link">
        New user? <a href="auth/register.php">Create an account</a>
    </div>
</div>

</body>
</html>
