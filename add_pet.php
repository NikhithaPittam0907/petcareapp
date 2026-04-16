<?php
include("../../db/config.php");

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['access_token']) ||
    !isset($_GET['token']) ||
    $_GET['token'] !== $_SESSION['access_token']
) {
    header("Location: ../../index.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$user_id = $_SESSION['user_id'];
$token = $_SESSION['access_token'];

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $breed = $_POST['breed'];
    $weight = $_POST['weight'];

    $conn->query(
        "INSERT INTO pets (user_id, name, age, breed, weight)
         VALUES ($user_id,'$name',$age,'$breed',$weight)"
    );

    header("Location: view_pet.php?token=".$token);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Pet</title>
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9}
header{background:linear-gradient(120deg,#4364f7,#6fb1fc);color:#fff;padding:20px;text-align:center}
.card{background:#fff;width:420px;margin:40px auto;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.12)}
label{font-weight:600;color:#555}
input{width:100%;padding:12px;margin:10px 0 18px;border-radius:6px;border:1px solid #ccc}
button{width:100%;padding:12px;background:#4364f7;color:#fff;border:none;border-radius:6px}
a{text-decoration:none;color:#4364f7;font-weight:600}
</style>
</head>

<body>
<header>
    <h2>Add Pet</h2>
    <p>Create a new pet profile</p>
</header>

<div class="card">
<form method="post">
    <label>Pet Name</label>
    <input type="text" name="name" required>

    <label>Age (years)</label>
    <input type="number" name="age" required>

    <label>Breed</label>
    <input type="text" name="breed" required>

    <label>Weight (kg)</label>
    <input type="number" step="0.1" name="weight" required>

    <button name="save">Save Pet</button>
</form>
<br>
<center><a href="view_pet.php?token=<?php echo $token; ?>">← Back</a></center>
</div>
</body>
</html>
